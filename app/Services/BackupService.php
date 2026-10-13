<?php

namespace App\Services;

use App\Models\Configuracao;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use ZipArchive;

/**
 * Serviço responsável pela geração e restauração de backups integrais do HUB.
 *
 * Inclui:
 * 1. Todos os dados relacionais e configurações do sistema em JSON estruturado;
 * 2. Todos os arquivos físicos de mídia (ícones de aplicativos, capas, galeria,
 *    logos de utilidades/painéis, logo personalizada e ícones de plataformas/métodos)
 *    armazenados no disco protegido (storage/app/private).
 */
class BackupService
{
    /**
     * Disco local protegido onde ficam os arquivos de mídia do sistema.
     */
    public const DISCO_STORAGE = 'local';

    /**
     * Tabelas do sistema incluídas no backup (ordem respeitando integridade de chaves).
     */
    public const TABELAS_BACKUP = [
        'configuracoes',
        'usuarios',
        'categorias',
        'plataformas',
        'metodos_download',
        'aplicativos',
        'aplicativo_categoria',
        'aplicativo_plataforma',
        'links_download',
        'imagens_aplicativo',
        'utilidades',
        'videos_tutoriais',
        'relatos_problemas',
        'downloads',
    ];

    /**
     * Pastas do storage que são empacotadas no backup de mídia.
     */
    public const PASTAS_MIDIA = [
        'aplicativos',
        'utilidades',
        'logo',
        'metodos',
        'plataformas',
    ];

    public function __construct(
        private readonly ConfiguracoesService $configuracoes,
        private readonly LogErroService $logErro
    ) {
    }

    /**
     * Retorna indicadores e estatísticas atuais do sistema para a interface de backup.
     *
     * @return array<string, mixed>
     */
    public function obterEstatisticas(): array
    {
        $disco = Storage::disk(self::DISCO_STORAGE);
        $arquivos = $this->listarArquivosMidia();
        $tamanhoTotalBytes = 0;

        foreach ($arquivos as $arq) {
            $tamanhoTotalBytes += $disco->size($arq);
        }

        return [
            'total_aplicativos' => DB::table('aplicativos')->count(),
            'total_utilidades' => DB::table('utilidades')->count(),
            'total_tutoriais' => DB::table('videos_tutoriais')->count(),
            'total_usuarios' => DB::table('usuarios')->count(),
            'total_downloads' => DB::table('downloads')->count(),
            'total_arquivos' => count($arquivos),
            'tamanho_total_formatado' => $this->formatarTamanhoBytes($tamanhoTotalBytes),
            'tamanho_total_bytes' => $tamanhoTotalBytes,
        ];
    }

    /**
     * Gera um arquivo ZIP completo contendo os dados do banco (dados.json),
     * manifest com metadados e todos os arquivos de imagem/logos em arquivos/.
     * Retorna o caminho absoluto do arquivo zip temporário.
     *
     * @throws Exception
     */
    public function exportarCompletoZip(): string
    {
        $dados = $this->extrairDadosTabelas();
        $arquivosMidia = $this->listarArquivosMidia();
        $disco = Storage::disk(self::DISCO_STORAGE);

        $tempDir = storage_path('app/temp');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $timestamp = date('Y-m-d-His');
        $zipPath = $tempDir . DIRECTORY_SEPARATOR . "backup-completo-hub-apps-{$timestamp}.zip";

        $zip = new ZipArchive();
        $status = $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($status !== true) {
            throw new Exception("Não foi possível criar o arquivo ZIP de backup (código de erro: {$status}).");
        }

        // 1. Dados relacionais em JSON formatado
        $dadosJson = json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $zip->addFromString('dados.json', $dadosJson);

        // 2. Manifest descritivo
        $manifest = [
            'sistema' => $this->configuracoes->get(Configuracao::CHAVE_NOME_SISTEMA) ?? 'HUB de Aplicativos',
            'formato' => 'hub_apps_backup_completo',
            'versao' => '2.0',
            'gerado_em' => date('c'),
            'total_arquivos' => count($arquivosMidia),
            'resumo_tabelas' => array_map(fn ($itens) => count($itens), $dados['tabelas']),
        ];
        $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // 3. Arquivos de mídia físicos
        foreach ($arquivosMidia as $caminhoRelativo) {
            if ($disco->exists($caminhoRelativo)) {
                $conteudo = $disco->get($caminhoRelativo);
                // Armazena dentro da pasta 'arquivos/' dentro do zip
                $zip->addFromString('arquivos/' . str_replace('\\', '/', $caminhoRelativo), $conteudo);
            }
        }

        $zip->close();

        return $zipPath;
    }

    /**
     * Gera o conteúdo JSON apenas com os dados e configurações do sistema.
     */
    public function exportarApenasDadosJson(): string
    {
        $dados = $this->extrairDadosTabelas();

        return json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Processa a restauração integral de um backup enviado via upload (.zip ou .json).
     *
     * @return array<string, mixed> Estatísticas da restauração realizada
     * @throws InvalidArgumentException|Exception
     */
    public function restaurarBackup(UploadedFile $arquivo): array
    {
        $extensao = strtolower($arquivo->getClientOriginalExtension());
        $nomeReal = $arquivo->getClientOriginalName();

        if ($extensao === 'zip') {
            return $this->restaurarDeZip($arquivo);
        }

        if ($extensao === 'json') {
            return $this->restaurarDeJson($arquivo);
        }

        throw new InvalidArgumentException(
            "Formato de arquivo inválido para backup ({$nomeReal}). Utilize arquivos .zip ou .json."
        );
    }

    /**
     * Restaura o sistema a partir de um pacote ZIP completo com banco e imagens.
     *
     * @throws InvalidArgumentException|Exception
     */
    protected function restaurarDeZip(UploadedFile $arquivo): array
    {
        $zip = new ZipArchive();
        $abriu = $zip->open($arquivo->getRealPath());

        if ($abriu !== true) {
            throw new InvalidArgumentException("Não foi possível abrir o arquivo ZIP enviado.");
        }

        // 1. Localizar arquivo JSON de dados dentro do ZIP
        $dadosJsonConteudo = null;
        $candidatosJson = ['dados.json', 'backup.json'];

        foreach ($candidatosJson as $cand) {
            $conteudo = $zip->getFromName($cand);
            if ($conteudo !== false) {
                $dadosJsonConteudo = $conteudo;
                break;
            }
        }

        // Se não achou pelos nomes padrão, busca qualquer .json na raiz
        if ($dadosJsonConteudo === null) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $nome = $zip->getNameIndex($i);
                if (str_ends_with(strtolower($nome), '.json') && !str_contains($nome, '/') && !str_contains($nome, '\\') && $nome !== 'manifest.json') {
                    $dadosJsonConteudo = $zip->getFromIndex($i);
                    break;
                }
            }
        }

        if ($dadosJsonConteudo === null) {
            $zip->close();
            throw new InvalidArgumentException(
                "O arquivo ZIP não contém os dados do backup (arquivo 'dados.json' ou correspondente não encontrado)."
            );
        }

        $dados = json_decode($dadosJsonConteudo, true);
        if (!is_array($dados)) {
            $zip->close();
            throw new InvalidArgumentException("O conteúdo JSON dentro do arquivo ZIP está corrompido ou inválido.");
        }

        // 2. Restaurar dados no banco
        $estatisticasBanco = $this->aplicarDadosNoBanco($dados);

        // 3. Restaurar arquivos de mídia físicos para storage/app/private
        $disco = Storage::disk(self::DISCO_STORAGE);
        $arquivosRestaurados = 0;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $nomeInterno = $zip->getNameIndex($i);

            // Sanitização de segurança contra Path Traversal / Zip Slip
            if (str_contains($nomeInterno, '..') || str_starts_with($nomeInterno, '/') || str_starts_with($nomeInterno, '\\')) {
                continue;
            }

            // Ignorar diretórios puros
            if (str_ends_with($nomeInterno, '/') || str_ends_with($nomeInterno, '\\')) {
                continue;
            }

            // Normalizar caminho relativo removendo prefixo 'arquivos/' se presente
            $caminhoNormalizado = $nomeInterno;
            if (str_starts_with($caminhoNormalizado, 'arquivos/')) {
                $caminhoNormalizado = substr($caminhoNormalizado, strlen('arquivos/'));
            }

            // Verificar se o arquivo pertence a uma das pastas de mídia do sistema
            $primeiraPasta = explode('/', $caminhoNormalizado)[0] ?? '';
            if (!in_array($primeiraPasta, self::PASTAS_MIDIA, true)) {
                continue;
            }

            $conteudoArquivo = $zip->getFromIndex($i);
            if ($conteudoArquivo !== false) {
                $disco->put($caminhoNormalizado, $conteudoArquivo);
                $arquivosRestaurados++;
            }
        }

        $zip->close();

        return array_merge($estatisticasBanco, [
            'total_arquivos_restaurados' => $arquivosRestaurados,
            'tipo_backup' => 'completo_zip',
        ]);
    }

    /**
     * Restaura os dados a partir de um arquivo JSON.
     *
     * @throws InvalidArgumentException
     */
    protected function restaurarDeJson(UploadedFile $arquivo): array
    {
        $conteudo = file_get_contents($arquivo->getRealPath());
        $dados = json_decode($conteudo, true);

        if (!is_array($dados)) {
            throw new InvalidArgumentException("O arquivo JSON de backup está corrompido ou é inválido.");
        }

        $estatisticasBanco = $this->aplicarDadosNoBanco($dados);

        return array_merge($estatisticasBanco, [
            'total_arquivos_restaurados' => 0,
            'tipo_backup' => 'dados_json',
        ]);
    }

    /**
     * Aplica o conteúdo do array de backup nas tabelas do banco de dados com integridade controlada.
     *
     * @param array<string, mixed> $dados
     * @return array<string, mixed>
     */
    protected function aplicarDadosNoBanco(array $dados): array
    {
        // Normaliza se veio no formato v2 ($dados['tabelas']) ou v1 ($dados na raiz)
        $tabelasDados = isset($dados['tabelas']) && is_array($dados['tabelas'])
            ? $dados['tabelas']
            : $dados;

        $totaisPorTabela = [];
        $totalGeralRegistros = 0;

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            foreach (self::TABELAS_BACKUP as $tabela) {
                // Se a tabela estiver presente no backup, limpa e insere
                if (isset($tabelasDados[$tabela]) && is_array($tabelasDados[$tabela])) {
                    DB::table($tabela)->truncate();

                    $linhas = $tabelasDados[$tabela];
                    $inseridos = 0;

                    foreach ($linhas as $linha) {
                        if (!is_array($linha)) {
                            continue;
                        }

                        // Tratamento de compatibilidade para tabela usuarios
                        if ($tabela === 'usuarios') {
                            if (empty($linha['senha_hash'])) {
                                $linha['senha_hash'] = bcrypt('Admin@2026');
                            }
                        }

                        // Tratamento de compatibilidade para imagens_aplicativo
                        if ($tabela === 'imagens_aplicativo') {
                            unset($linha['base64']);
                        }

                        // Normalização de campos datetime (converte ISO-8601 para formato MySQL Y-m-d H:i:s)
                        foreach (['created_at', 'updated_at', 'deleted_at', 'realizado_em', 'bloqueado_ate', 'ultimo_login_em', 'respondido_em'] as $campoData) {
                            if (!empty($linha[$campoData]) && is_string($linha[$campoData])) {
                                $ts = strtotime($linha[$campoData]);
                                if ($ts !== false) {
                                    $linha[$campoData] = date('Y-m-d H:i:s', $ts);
                                }
                            }
                        }

                        DB::table($tabela)->insert($linha);
                        $inseridos++;
                    }

                    $totaisPorTabela[$tabela] = $inseridos;
                    $totalGeralRegistros += $inseridos;
                }
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        return [
            'tabelas_restauradas' => $totaisPorTabela,
            'total_registros_restaurados' => $totalGeralRegistros,
        ];
    }

    /**
     * Extrai todos os dados de todas as tabelas mapeadas para compor o JSON.
     *
     * @return array<string, mixed>
     */
    protected function extrairDadosTabelas(): array
    {
        $dadosTabelas = [];

        foreach (self::TABELAS_BACKUP as $tabela) {
            $dadosTabelas[$tabela] = DB::table($tabela)->get()->map(function ($item) {
                return (array) $item;
            })->all();
        }

        return [
            'formato' => 'hub_apps_backup_completo',
            'versao' => '2.0',
            'exportado_em' => date('c'),
            'sistema' => $this->configuracoes->get(Configuracao::CHAVE_NOME_SISTEMA) ?? 'HUB de Aplicativos',
            'tabelas' => $dadosTabelas,
        ];
    }

    /**
     * Retorna lista de todos os arquivos de mídia armazenados no disco protegido.
     *
     * @return array<int, string>
     */
    protected function listarArquivosMidia(): array
    {
        $disco = Storage::disk(self::DISCO_STORAGE);
        $arquivos = [];

        foreach (self::PASTAS_MIDIA as $pasta) {
            if ($disco->exists($pasta)) {
                $subArquivos = $disco->allFiles($pasta);
                foreach ($subArquivos as $arq) {
                    if (!str_ends_with($arq, '.gitignore')) {
                        $arquivos[] = $arq;
                    }
                }
            }
        }

        return $arquivos;
    }

    /**
     * Formata tamanho em bytes para leitura humana (KB, MB, GB).
     */
    protected function formatarTamanhoBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2, ',', '.') . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.') . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1, ',', '.') . ' KB';
        }

        return $bytes . ' B';
    }
}
