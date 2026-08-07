<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImportacaoCsvRequest;
use App\Services\ImportacaoCsvService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Importação em massa de aplicativos via CSV (FSD seções 12 e 13):
 * download do modelo de referência, upload do arquivo e relatório de
 * erros por linha. Acesso restrito ao administrador.
 */
class ImportacaoController extends Controller
{
    public function __construct(private ImportacaoCsvService $importacao)
    {
    }

    /**
     * Tela de importação: formulário de upload e relatório da última
     * importação (via sessão), quando houver.
     */
    public function index(): View
    {
        return view('admin.importacoes.index');
    }

    /**
     * Processa o arquivo CSV enviado e devolve o relatório da importação
     * (aplicativos importados e erros por linha, quando houver).
     */
    public function importar(ImportacaoCsvRequest $request): RedirectResponse
    {
        try {
            $resultado = $this->importacao->importar($request->file('arquivo'));
        } catch (InvalidArgumentException $erro) {
            return back()->with('erro', $erro->getMessage());
        }

        if ($resultado['importados'] === 0 && $resultado['erros'] === []) {
            return back()->with('aviso', 'Nenhuma linha de dados foi encontrada no arquivo.');
        }

        $mensagem = $resultado['importados'] === 1
            ? '1 aplicativo importado com sucesso.'
            : "{$resultado['importados']} aplicativos importados com sucesso.";

        return back()
            ->with('sucesso', $mensagem)
            ->with('importacao_resultado', $resultado['erros']);
    }

    /**
     * Baixa o modelo de referência do CSV de importação, com o cabeçalho
     * e uma linha de exemplo.
     */
    public function modelo(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $arquivo = fopen('php://output', 'w');
            fwrite($arquivo, "\xEF\xBB\xBF");
            fputcsv($arquivo, ImportacaoCsvService::COLUNAS, ';');
            fputcsv($arquivo, [
                'Nome do aplicativo',
                'Descreva o aplicativo nesta coluna.',
                '1.0.0',
                '2026-01-01',
                'ativo',
                'https://youtube.com/exemplo',
                'https://drive.google.com/exemplo',
                'TV Box;Mobile',
                'Computador;Mobile',
                'Mobile;direto;https://exemplo.com/app.apk|Computador;ntdown;https://exemplo.com/app2.apk',
            ], ';');
            fclose($arquivo);
        }, 'modelo-importacao-aplicativos.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
