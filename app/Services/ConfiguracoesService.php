<?php

namespace App\Services;

use App\Models\Configuracao;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Serviço de configurações globais do HUB (FSD seção 20).
 *
 * Lê as configurações da tabela `configuracoes` e, quando uma chave está
 * ausente, usa o valor padrão definido em `config/config.php`
 * (`configuracoes_padrao`). Os valores são consultados uma única vez por
 * requisição (cache em memória) para evitar consultas repetidas.
 */
class ConfiguracoesService
{
    /**
     * Prefixo usado no valor da chave `logo` quando o arquivo está no
     * storage protegido (servido via controller, sem exposição pública).
     */
    public const PREFIXO_LOGO_STORAGE = 'storage:';

    /**
     * Disco local protegido (storage/app/private), mesmo padrão das imagens.
     */
    public const DISCO_LOGO = 'local';

    /**
     * Pasta do logo no storage protegido.
     */
    public const PASTA_LOGO = 'logo';

    /**
     * Valores carregados da tabela (chave => valor).
     *
     * @var array<string, string|null>
     */
    protected array $valores = [];

    /**
     * Indica se a tabela já foi consultada nesta requisição.
     */
    protected bool $carregado = false;

    /**
     * Retorna o valor de uma configuração, com fallback para o padrão.
     */
    public function get(string $chave): ?string
    {
        $this->carregar();

        return array_key_exists($chave, $this->valores)
            ? $this->valores[$chave]
            : $this->padrao($chave);
    }

    /**
     * Retorna o valor de uma configuração como inteiro.
     */
    public function getInt(string $chave, int $padraoFallback = 0): int
    {
        return (int) ($this->get($chave) ?? (string) $padraoFallback);
    }

    /**
     * Retorna o valor de uma configuração como booleano.
     */
    public function getBool(string $chave, bool $padraoFallback = false): bool
    {
        $valor = $this->get($chave);

        if ($valor === null) {
            return $padraoFallback;
        }

        return filter_var($valor, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Define (ou cria) o valor de uma configuração na tabela, registrando
     * a auditoria. Atualiza a cache da requisição em seguida.
     */
    public function definir(string $chave, ?string $valor, ?int $usuarioId = null): void
    {
        $usuarioId ??= Auth::check() ? Auth::id() : null;

        $registro = Configuracao::where('chave', $chave)->first();

        if ($registro) {
            $registro->forceFill([
                'valor' => $valor,
                'updated_by' => $usuarioId,
            ])->save();
        } else {
            Configuracao::create([
                'chave' => $chave,
                'valor' => $valor,
                'created_by' => $usuarioId,
                'updated_by' => $usuarioId,
            ]);
        }

        $this->valores[$chave] = $valor;
        $this->carregado = true;
    }

    /**
     * Valor padrão da chave definido em config/config.php.
     */
    protected function padrao(string $chave): ?string
    {
        $valor = config("config.configuracoes_padrao.{$chave}");

        return $valor === null ? null : (string) $valor;
    }

    /**
     * Carrega uma única vez todos os valores da tabela na requisição.
     */
    protected function carregar(): void
    {
        if ($this->carregado) {
            return;
        }

        $this->valores = Configuracao::query()
            ->pluck('valor', 'chave')
            ->all();

        $this->carregado = true;
    }

    /*
    |--------------------------------------------------------------------------
    | Logo do sistema
    |--------------------------------------------------------------------------
    | O valor da chave `logo` pode ser:
    |  - `img/logo.png` (padrão da instalação, asset público);
    |  - `storage:logo/{arquivo}` (arquivo enviado pelo administrador,
    |    gravado no storage protegido e servido pelo controller).
    */

    /**
     * Retorna a URL pública do logo conforme o valor configurado.
     */
    public function urlLogo(): string
    {
        $valor = $this->get(Configuracao::CHAVE_LOGO) ?? 'img/logo.png';

        if (str_starts_with($valor, self::PREFIXO_LOGO_STORAGE)) {
            return route('configuracoes.logo');
        }

        return asset($valor);
    }

    /**
     * Retorna o caminho do arquivo no storage protegido quando a logo
     * configurada é personalizada; caso contrário, retorna null.
     */
    public function caminhoLogoStorage(): ?string
    {
        $valor = $this->get(Configuracao::CHAVE_LOGO) ?? '';

        if (! str_starts_with($valor, self::PREFIXO_LOGO_STORAGE)) {
            return null;
        }

        return substr($valor, strlen(self::PREFIXO_LOGO_STORAGE));
    }

    /**
     * Grava a logo enviada pelo administrador no storage protegido,
     * remove a logo anterior (se houver) e atualiza a configuração.
     * Retorna o novo valor da chave `logo`.
     */
    public function definirLogo(UploadedFile $arquivo, ?int $usuarioId = null): string
    {
        $disco = Storage::disk(self::DISCO_LOGO);
        $caminho = self::PASTA_LOGO.'/'.$arquivo->hashName();

        $disco->put($caminho, (string) file_get_contents($arquivo->getRealPath()));

        $anterior = $this->caminhoLogoStorage();
        $novoValor = self::PREFIXO_LOGO_STORAGE.$caminho;

        $this->definir(Configuracao::CHAVE_LOGO, $novoValor, $usuarioId);

        if ($anterior !== null && $anterior !== $caminho && $disco->exists($anterior)) {
            $disco->delete($anterior);
        }

        return $novoValor;
    }

    /**
     * Remove a logo personalizada (arquivo do storage) e restaura o valor
     * padrão `img/logo.png`.
     */
    public function removerLogo(?int $usuarioId = null): void
    {
        $anterior = $this->caminhoLogoStorage();

        $this->definir(
            Configuracao::CHAVE_LOGO,
            (string) config('config.configuracoes_padrao.logo', 'img/logo.png'),
            $usuarioId
        );

        if ($anterior !== null && Storage::disk(self::DISCO_LOGO)->exists($anterior)) {
            Storage::disk(self::DISCO_LOGO)->delete($anterior);
        }
    }

    /**
     * Exibe o arquivo da logo personalizada servido pelo controller.
     * Retorna 404 quando não houver logo personalizada ou o arquivo
     * não existir (nunca expõe o arquivo padrão público por esta rota).
     */
    public function exibirLogo(): \Symfony\Component\HttpFoundation\Response
    {
        $caminho = $this->caminhoLogoStorage();
        $disco = Storage::disk(self::DISCO_LOGO);

        if ($caminho === null || ! $disco->exists($caminho)) {
            abort(404, 'Logo não encontrada.');
        }

        return response(
            $disco->get($caminho),
            200,
            ['Content-Type' => $disco->mimeType($caminho) ?: 'application/octet-stream']
        );
    }
}
