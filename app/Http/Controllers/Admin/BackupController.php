<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RestaurarBackupRequest;
use App\Services\BackupService;
use App\Services\LogErroService;
use Exception;
use Illuminate\Http\RedirectResponse;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller responsável pelo gerenciamento de Backup Integral do HUB.
 *
 * Permite a exportação completa (banco de dados + mídias/imagens/logos em .zip)
 * e a restauração atômica com validação e segurança.
 */
class BackupController extends Controller
{
    public function __construct(
        private readonly BackupService $backup,
        private readonly LogErroService $logErro
    ) {
    }

    /**
     * Gera e envia o pacote ZIP completo do sistema (Banco + Imagens + Logos).
     */
    public function download(): BinaryFileResponse|RedirectResponse
    {
        try {
            $zipPath = $this->backup->exportarCompletoZip();
            $nomeArquivo = basename($zipPath);

            return response()->download($zipPath, $nomeArquivo, [
                'Content-Type' => 'application/zip',
            ])->deleteFileAfterSend(true);
        } catch (Exception $erro) {
            $this->logErro->registrar($erro, 'backup_exportacao_zip');

            return redirect()->route('admin.configuracoes.index')
                ->with('erro', 'Não foi possível gerar o backup completo: ' . $erro->getMessage());
        }
    }

    /**
     * Gera e envia apenas o arquivo JSON com as tabelas e dados relacionais.
     */
    public function downloadJson(): StreamedResponse
    {
        $nomeArquivo = 'backup-dados-hub-apps-' . date('Y-m-d-His') . '.json';

        return response()->streamDownload(function (): void {
            echo $this->backup->exportarApenasDadosJson();
        }, $nomeArquivo, [
            'Content-Type' => 'application/json; charset=UTF-8',
        ]);
    }

    /**
     * Processa a restauração do sistema a partir do arquivo de backup enviado.
     */
    public function restaurar(RestaurarBackupRequest $request): RedirectResponse
    {
        try {
            $resultado = $this->backup->restaurarBackup($request->file('arquivo'));

            $totalReg = $resultado['total_registros_restaurados'] ?? 0;
            $totalArq = $resultado['total_arquivos_restaurados'] ?? 0;

            if ($resultado['tipo_backup'] === 'completo_zip') {
                $mensagem = "Backup completo restaurado com sucesso! {$totalReg} registros no banco de dados e {$totalArq} imagens/arquivos físicos foram restabelecidos.";
            } else {
                $mensagem = "Backup de dados restaurado com sucesso! {$totalReg} registros no banco de dados foram restabelecidos.";
            }

            return redirect()->route('admin.configuracoes.index')
                ->with('sucesso', $mensagem)
                ->with('backup_restaurado', true);
        } catch (InvalidArgumentException $erro) {
            return redirect()->route('admin.configuracoes.index')
                ->with('erro', $erro->getMessage());
        } catch (Exception $erro) {
            $this->logErro->registrar($erro, 'backup_restauracao');

            return redirect()->route('admin.configuracoes.index')
                ->with('erro', 'Ocorreu um erro ao restaurar o backup: ' . $erro->getMessage());
        }
    }
}
