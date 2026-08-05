<?php

namespace App\Services;

use App\Models\Configuracao;
use Illuminate\Support\Facades\Auth;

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
}
