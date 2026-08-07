<?php

namespace App\Services;

use App\Models\Aplicativo;
use App\Models\Categoria;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Throwable;

/**
 * Importação em massa de aplicativos via CSV (FSD seções 12, 13 e 14).
 *
 * O formato segue exatamente o CSV de exportação (Fase 11), permitindo a
 * reimportação dos dados exportados. Validação linha a linha com
 * transação por linha: uma linha inválida é registrada no relatório de
 * erros (número da linha e motivo) e não é importada. O cabeçalho deve
 * corresponder às colunas do sistema; arquivos com formato diferente são
 * rejeitados com mensagem genérica e segura.
 */
class ImportacaoCsvService
{
    /**
     * Colunas do CSV de aplicativos, na ordem definida para importação e
     * exportação (FSD seção 12). `categorias` e `plataformas` são nomes
     * separados por `;`; `links_download` é `plataforma;metodo;url`
     * separado por `|`.
     *
     * @var list<string>
     */
    public const COLUNAS = [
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

    /**
     * Métodos de download aceitos na coluna `links_download`.
     *
     * @var list<string>
     */
    public const METODOS_VALIDOS = [
        LinkDownload::METODO_AFTV_NEWS,
        LinkDownload::METODO_NTDOWN,
        LinkDownload::METODO_DIRETO,
    ];

    public function __construct(protected LogErroService $logs)
    {
    }

    /**
     * Importa os aplicativos de um arquivo CSV.
     *
     * @return array{importados: int, erros: array<int, string>} Contagem de
     *               linhas importadas e mapa de erros por número de linha
     *               (1-based, linha do arquivo original).
     *
     * @throws InvalidArgumentException Quando o arquivo não é um CSV válido
     *                                  (cabeçalho incompatível ou ilegível).
     */
    public function importar(UploadedFile $arquivo): array
    {
        $caminho = $arquivo->getRealPath();

        if ($caminho === false || ! is_readable($caminho)) {
            throw new InvalidArgumentException('Arquivo inválido.');
        }

        $handle = fopen($caminho, 'r');

        if ($handle === false) {
            throw new InvalidArgumentException('Arquivo inválido.');
        }

        try {
            $separador = $this->detectarSeparador($handle);
            $colunas = $this->lerCabecalho($handle, $separador);

            $categorias = $this->mapaPorNomeOuSlug(Categoria::all());
            $plataformas = $this->mapaPorNomeOuSlug(Plataforma::all());

            $importados = 0;
            $erros = [];
            $numeroLinha = 1;

            while (($linha = fgetcsv($handle, 0, $separador)) !== false) {
                $numeroLinha++;

                if ($this->linhaVazia($linha)) {
                    continue;
                }

                if (count($linha) !== count($colunas)) {
                    $erros[$numeroLinha] = 'Número de colunas inválido.';
                    continue;
                }

                $dados = array_combine($colunas, $linha);
                $preparado = $this->prepararLinha($dados, $categorias, $plataformas);

                if ($preparado['erro'] !== null) {
                    $erros[$numeroLinha] = $preparado['erro'];
                    continue;
                }

                try {
                    $this->importarLinha($preparado['dados']);
                    $importados++;
                } catch (Throwable $erro) {
                    // Detalhe técnico no log; mensagem segura no relatório.
                    $this->logs->registrarExcecao($erro);
                    $erros[$numeroLinha] = 'Não foi possível importar a linha.';
                }
            }

            return [
                'importados' => $importados,
                'erros' => $erros,
            ];
        } finally {
            fclose($handle);
        }
    }

    /**
     * Detecta o separador de colunas pela primeira linha do arquivo.
     * A exportação do sistema usa `;` (Excel pt-BR); arquivos gerados em
     * outros locais com `,` também são aceitos.
     */
    private function detectarSeparador($handle): string
    {
        $primeiraLinha = (string) fgets($handle);
        rewind($handle);

        return str_contains($primeiraLinha, ';') ? ';' : ',';
    }

    /**
     * Lê e valida o cabeçalho do CSV. O BOM UTF-8 (gravado pela
     * exportação) é removido do primeiro campo.
     *
     * @return list<string>
     */
    private function lerCabecalho($handle, string $separador): array
    {
        $linha = fgetcsv($handle, 0, $separador);

        if (! is_array($linha)) {
            throw new InvalidArgumentException('Arquivo inválido.');
        }

        $colunas = array_map(
            fn ($coluna) => mb_strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $coluna))),
            $linha
        );

        if ($colunas !== self::COLUNAS) {
            throw new InvalidArgumentException('Arquivo inválido.');
        }

        return $colunas;
    }

    /**
     * Mapa de ids por nome ou slug normalizado (resolução das entidades
     * fixas por nome, como na exportação).
     *
     * @param  Collection<int, Categoria|Plataforma>  $registros
     * @return array<string, int>
     */
    private function mapaPorNomeOuSlug(Collection $registros): array
    {
        $mapa = [];

        foreach ($registros as $registro) {
            $mapa[$this->normalizar($registro->nome)] = $registro->id;

            if ($registro->slug !== null) {
                $mapa[$this->normalizar($registro->slug)] = $registro->id;
            }
        }

        return $mapa;
    }

    /**
     * Normaliza um nome para comparação case-insensitive.
     */
    private function normalizar(string $valor): string
    {
        return mb_strtolower(trim($valor));
    }

    /**
     * Verifica se a linha do CSV está totalmente vazia.
     *
     * @param  list<mixed>  $linha
     */
    private function linhaVazia(array $linha): bool
    {
        foreach ($linha as $campo) {
            if (trim((string) $campo) !== '') {
                return false;
            }
        }

        return true;
    }

    /**
     * Valida e prepara uma linha do CSV para importação.
     *
     * @param  array<string, mixed>  $dados
     * @param  array<string, int>  $categorias
     * @param  array<string, int>  $plataformas
     * @return array{erro: ?string, dados: array<string, mixed>} `erro`
     *               contém o motivo quando a linha é inválida; `dados`
     *               contém os campos limpos e os vínculos resolvidos.
     */
    private function prepararLinha(array $dados, array $categorias, array $plataformas): array
    {
        $nome = trim((string) ($dados['nome'] ?? ''));
        $descricao = trim((string) ($dados['descricao'] ?? ''));
        $versao = trim((string) ($dados['versao'] ?? ''));
        $dataAtualizacao = trim((string) ($dados['data_atualizacao'] ?? ''));
        $status = trim((string) ($dados['status'] ?? ''));
        $linkYoutube = trim((string) ($dados['link_youtube'] ?? ''));
        $linkGoogleDrive = trim((string) ($dados['link_google_drive'] ?? ''));

        if ($nome === '') {
            return $this->linhaInvalida('Informe o nome do aplicativo.');
        }

        if (mb_strlen($nome) > 190) {
            return $this->linhaInvalida('O nome deve ter no máximo 190 caracteres.');
        }

        if ($descricao === '') {
            return $this->linhaInvalida('Informe a descrição do aplicativo.');
        }

        if ($versao === '') {
            return $this->linhaInvalida('Informe a versão disponível.');
        }

        if (mb_strlen($versao) > 50) {
            return $this->linhaInvalida('A versão deve ter no máximo 50 caracteres.');
        }

        if (! $this->dataValida($dataAtualizacao)) {
            return $this->linhaInvalida('Informe uma data de atualização válida (AAAA-MM-DD).');
        }

        if ($status !== '' && ! in_array($status, [Aplicativo::STATUS_ATIVO, Aplicativo::STATUS_INATIVO], true)) {
            return $this->linhaInvalida('Status inválido.');
        }

        if ($linkYoutube !== '' && ! $this->urlValida($linkYoutube)) {
            return $this->linhaInvalida('URL inválida no link do YouTube.');
        }

        if ($linkGoogleDrive !== '' && ! $this->urlValida($linkGoogleDrive)) {
            return $this->linhaInvalida('URL inválida no link do Google Drive.');
        }

        [$erroCategorias, $idsCategorias] = $this->resolverIds(
            (string) ($dados['categorias'] ?? ''),
            $categorias,
            'categoria'
        );

        if ($erroCategorias !== null) {
            return $this->linhaInvalida($erroCategorias);
        }

        [$erroPlataformas, $idsPlataformas] = $this->resolverIds(
            (string) ($dados['plataformas'] ?? ''),
            $plataformas,
            'plataforma'
        );

        if ($erroPlataformas !== null) {
            return $this->linhaInvalida($erroPlataformas);
        }

        [$erroLinks, $links] = $this->resolverLinks(
            (string) ($dados['links_download'] ?? ''),
            $plataformas
        );

        if ($erroLinks !== null) {
            return $this->linhaInvalida($erroLinks);
        }

        return [
            'erro' => null,
            'dados' => [
                'nome' => $nome,
                'descricao' => $descricao,
                'versao' => $versao,
                'data_atualizacao' => $dataAtualizacao,
                'status' => $status !== '' ? $status : Aplicativo::STATUS_ATIVO,
                'link_youtube' => $linkYoutube !== '' ? $linkYoutube : null,
                'link_google_drive' => $linkGoogleDrive !== '' ? $linkGoogleDrive : null,
                'ids_categorias' => $idsCategorias,
                'ids_plataformas' => $idsPlataformas,
                'links' => $links,
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $dados
     * @return array{erro: ?string, dados: array<string, mixed>}
     */
    private function linhaInvalida(string $motivo): array
    {
        return ['erro' => $motivo, 'dados' => []];
    }

    /**
     * Valida uma data no formato AAAA-MM-DD.
     */
    private function dataValida(string $valor): bool
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor) !== 1) {
            return false;
        }

        [$ano, $mes, $dia] = array_map('intval', explode('-', $valor));

        return checkdate($mes, $dia, $ano);
    }

    /**
     * Valida uma URL absoluta http/https (mesmo critério das telas).
     */
    private function urlValida(string $valor): bool
    {
        return filter_var($valor, FILTER_VALIDATE_URL) !== false
            && preg_match('#^https?://#i', $valor) === 1;
    }

    /**
     * Resolve os nomes separados por `;` de categorias ou plataformas nos
     * ids correspondentes.
     *
     * @param  array<string, int>  $mapa
     * @return array{0: ?string, 1: list<int>} Motivo do erro (ou null) e
     *                                         ids resolvidos.
     */
    private function resolverIds(string $valores, array $mapa, string $rotulo): array
    {
        $nomes = array_values(array_filter(
            array_map(fn ($nome) => trim((string) $nome), explode(';', $valores)),
            fn ($nome) => $nome !== ''
        ));

        if ($nomes === []) {
            return ["Selecione ao menos uma {$rotulo}.", []];
        }

        $ids = [];

        foreach ($nomes as $nome) {
            $id = $mapa[$this->normalizar($nome)] ?? null;

            if ($id === null) {
                $rotuloFormatado = ucfirst($rotulo);

                return ["{$rotuloFormatado} inválida: {$nome}.", []];
            }

            $ids[] = (int) $id;
        }

        return [null, array_values(array_unique($ids))];
    }

    /**
     * Resolve a coluna `links_download` (`plataforma;metodo;url` separados
     * por `|`) na estrutura de criação dos links.
     *
     * @param  array<string, int>  $mapaPlataformas
     * @return array{0: ?string, 1: list<array{plataforma_id: int, metodo: string, url: string}>}
     */
    private function resolverLinks(string $valores, array $mapaPlataformas): array
    {
        if (trim($valores) === '') {
            return [null, []];
        }

        $itens = array_values(array_filter(
            array_map('trim', explode('|', $valores)),
            fn ($item) => $item !== ''
        ));

        $links = [];

        foreach ($itens as $item) {
            $partes = array_map('trim', explode(';', $item));

            if (count($partes) !== 3) {
                return ["Link de download inválido: {$item}.", []];
            }

            [$plataforma, $metodo, $url] = $partes;
            $plataformaId = $mapaPlataformas[$this->normalizar($plataforma)] ?? null;

            if ($plataformaId === null) {
                return ["Plataforma inválida no link: {$plataforma}.", []];
            }

            if (! in_array($metodo, self::METODOS_VALIDOS, true)) {
                return ["Método de download inválido no link: {$metodo}.", []];
            }

            if (! $this->urlValida($url)) {
                return ["URL inválida no link: {$url}.", []];
            }

            $links[] = [
                'plataforma_id' => (int) $plataformaId,
                'metodo' => $metodo,
                'url' => $url,
            ];
        }

        return [null, $links];
    }

    /**
     * Persiste uma linha válida dentro de uma transação: aplicativo,
     * vínculos de categorias/plataformas e links de download (ativos, na
     * ordem do arquivo). A auditoria é preenchida pela trait Auditavel.
     *
     * @param  array<string, mixed>  $dados
     */
    private function importarLinha(array $dados): void
    {
        DB::transaction(function () use ($dados): void {
            $aplicativo = Aplicativo::create([
                'nome' => $dados['nome'],
                'descricao' => $dados['descricao'],
                'versao' => $dados['versao'],
                'data_atualizacao' => $dados['data_atualizacao'],
                'status' => $dados['status'],
                'link_youtube' => $dados['link_youtube'],
                'link_google_drive' => $dados['link_google_drive'],
            ]);

            $aplicativo->categorias()->sync($dados['ids_categorias']);
            $aplicativo->plataformas()->sync($dados['ids_plataformas']);

            foreach ($dados['links'] as $indice => $link) {
                $aplicativo->linksDownload()->create([
                    'plataforma_id' => $link['plataforma_id'],
                    'metodo' => $link['metodo'],
                    'url' => $link['url'],
                    'status' => LinkDownload::STATUS_ATIVO,
                    'ordem' => $indice,
                ]);
            }
        });
    }
}
