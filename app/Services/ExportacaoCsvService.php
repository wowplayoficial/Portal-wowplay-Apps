<?php

namespace App\Services;

use App\Models\Aplicativo;
use App\Models\Download;
use App\Models\LinkDownload;
use App\Models\Usuario;
use Closure;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Exportações em CSV (FSD seções 12 e 22): aplicativos, usuários e
 * histórico de downloads, respeitando os filtros e as permissões das
 * telas administrativas. Acesso restrito ao administrador (garantido
 * pelas rotas). Usuários nunca são exportados com senha ou hash.
 *
 * Formato dos arquivos: separador de coluna `;` e BOM UTF-8, para
 * abertura correta no Excel (padrão pt-BR). O CSV de aplicativos usa o
 * mesmo formato do CSV de importação (Fase 12), permitindo a
 * reimportação dos dados exportados.
 */
class ExportacaoCsvService
{
    /**
     * Separador de colunas do CSV (padrão Excel pt-BR).
     */
    public const SEPARADOR = ';';

    /**
     * Exporta os aplicativos considerando os filtros da listagem
     * administrativa (status, categoria e busca).
     *
     * @param  array<string, mixed>  $filtros
     */
    public function aplicativos(array $filtros): StreamedResponse
    {
        $cabecalho = [
            'nome',
            'descricao',
            'versao',
            'data_atualizacao',
            'status',
            'link_youtube',
            'link_google_drive',
            'categorias',
            'plataformas',
            'links_download',
        ];

        return $this->stream('aplicativos.csv', $cabecalho, function ($arquivo) use ($filtros): void {
            Aplicativo::query()
                ->with(['categorias', 'plataformas', 'linksDownload.plataforma'])
                ->filtros($filtros)
                ->orderBy('nome')
                ->chunk(200, function ($aplicativos) use ($arquivo): void {
                    foreach ($aplicativos as $aplicativo) {
                        $categorias = $aplicativo->categorias
                            ->sortBy('nome')
                            ->pluck('nome')
                            ->join(self::SEPARADOR);

                        $plataformas = $aplicativo->plataformas
                            ->sortBy('nome')
                            ->pluck('nome')
                            ->join(self::SEPARADOR);

                        $links = $aplicativo->linksDownload
                            ->sortBy('ordem')
                            ->map(fn ($link) => ($link->plataforma->nome ?? '')
                                .self::SEPARADOR
                                .$link->metodo
                                .self::SEPARADOR
                                .$link->url)
                            ->join('|');

                        $this->escreverLinha($arquivo, [
                            $aplicativo->nome,
                            $aplicativo->descricao,
                            $aplicativo->versao,
                            $aplicativo->data_atualizacao?->format('Y-m-d'),
                            $aplicativo->status,
                            $aplicativo->link_youtube ?? '',
                            $aplicativo->link_google_drive ?? '',
                            $categorias,
                            $plataformas,
                            $links,
                        ]);
                    }
                });
        });
    }

    /**
     * Exporta os usuários considerando os filtros da listagem
     * administrativa (status, perfil e busca). Nunca inclui senha ou hash.
     *
     * @param  array<string, mixed>  $filtros
     */
    public function usuarios(array $filtros): StreamedResponse
    {
        $cabecalho = ['nome', 'email', 'perfil', 'status'];

        return $this->stream('usuarios.csv', $cabecalho, function ($arquivo) use ($filtros): void {
            Usuario::query()
                ->filtros($filtros)
                ->orderBy('nome')
                ->chunk(200, function ($usuarios) use ($arquivo): void {
                    foreach ($usuarios as $usuario) {
                        $this->escreverLinha($arquivo, [
                            $usuario->nome,
                            $usuario->email,
                            $usuario->perfil,
                            $usuario->status,
                        ]);
                    }
                });
        });
    }

    /**
     * Exporta o histórico de downloads com os mesmos filtros do relatório
     * (período, plataforma, método, usuário e aplicativo).
     *
     * @param  array<string, mixed>  $filtros
     */
    public function downloads(array $filtros): StreamedResponse
    {
        $cabecalho = ['aplicativo', 'usuario', 'plataforma', 'metodo', 'realizado_em'];

        return $this->stream('downloads.csv', $cabecalho, function ($arquivo) use ($filtros): void {
            Download::query()
                ->filtros($filtros)
                ->with([
                    'usuario',
                    'plataforma',
                    'aplicativo' => fn ($q) => $q->withTrashed(),
                ])
                ->orderByDesc('realizado_em')
                ->orderByDesc('id')
                ->chunk(200, function ($downloads) use ($arquivo): void {
                    foreach ($downloads as $download) {
                        $this->escreverLinha($arquivo, [
                            $download->aplicativo?->nome ?? '',
                            $download->usuario?->nome ?? '',
                            $download->plataforma?->nome ?? '',
                            LinkDownload::rotulosMetodos()[$download->metodo] ?? $download->metodo,
                            $download->realizado_em?->format('d/m/Y H:i') ?? '',
                        ]);
                    }
                });
        });
    }

    /**
     * Cria a resposta de download de um CSV com BOM UTF-8, escrevendo o
     * cabeçalho e delegando as linhas ao callback informado.
     *
     * @param  list<string>  $cabecalho
     */
    private function stream(string $nomeArquivo, array $cabecalho, Closure $gravaLinhas): StreamedResponse
    {
        return response()->streamDownload(function () use ($cabecalho, $gravaLinhas): void {
            $arquivo = fopen('php://output', 'w');
            fwrite($arquivo, "\xEF\xBB\xBF");
            $this->escreverLinha($arquivo, $cabecalho);
            $gravaLinhas($arquivo);
            fclose($arquivo);
        }, $nomeArquivo, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Escreve uma linha no arquivo CSV com o separador do sistema.
     *
     * Células que iniciam com caracteres de fórmula (=, +, -, @) recebem
     * um apóstrofo inicial para evitar injeção de fórmula ao abrir o
     * arquivo em planilhas (FSD seção 24 — proteção de exportações).
     *
     * @param  resource  $arquivo
     * @param  list<mixed>  $campos
     */
    private function escreverLinha($arquivo, array $campos): void
    {
        fputcsv($arquivo, array_map([self::class, 'sanitizarCelula'], $campos), self::SEPARADOR);
    }

    /**
     * Neutraliza células que comecem com caracteres interpretados como
     * fórmula por planilhas (OWASP CSV Injection).
     */
    private static function sanitizarCelula(mixed $valor): string
    {
        $texto = (string) $valor;

        if ($texto !== '' && preg_match('/^[=+\-@]/', $texto) === 1) {
            return "'".$texto;
        }

        return $texto;
    }
}
