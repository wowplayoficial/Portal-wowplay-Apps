<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MetodoDownloadIconeRequest;
use App\Http\Requests\MetodoDownloadRequest;
use App\Models\MetodoDownload;
use App\Services\ExclusaoService;
use App\Services\MetodoDownloadIconeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gestão administrativa dos métodos de download (desvio aprovado do FSD
 * seção 11): o administrador pode cadastrar, editar, ativar/desativar e
 * excluir métodos além dos padrão (AFTV News Downloader, NTDOWN e
 * Download direto). Também gerencia o ícone exibido no catálogo.
 */
class MetodoDownloadController extends Controller
{
    public function __construct(
        private ExclusaoService $exclusao,
        private MetodoDownloadIconeService $icones
    ) {
    }

    /**
     * Lista os métodos com o número de links e downloads que os utilizam.
     * Aceita o parâmetro opcional `editar` para carregar um método no
     * formulário de edição.
     */
    public function index(Request $request): View
    {
        $metodos = MetodoDownload::query()
            ->withCount('linksDownload')
            ->orderBy('ordem')
            ->orderBy('nome')
            ->get();

        $metodoParaEditar = null;
        $editarId = $request->integer('editar');

        if ($editarId > 0) {
            $metodoParaEditar = MetodoDownload::find($editarId);
        }

        return view('admin.metodos.index', compact('metodos', 'metodoParaEditar'));
    }

    /**
     * Cadastra um novo método de download.
     */
    public function store(MetodoDownloadRequest $request): RedirectResponse
    {
        MetodoDownload::create($this->dados($request));

        return redirect()->route('admin.metodos.index')
            ->with('sucesso', 'Método de download cadastrado com sucesso.');
    }

    /**
     * Atualiza os dados de um método de download.
     */
    public function update(MetodoDownloadRequest $request, MetodoDownload $metodo): RedirectResponse
    {
        $metodo->update($this->dados($request));

        return redirect()->route('admin.metodos.index')
            ->with('sucesso', 'Método de download atualizado com sucesso.');
    }

    /**
     * Ativa ou desativa um método de download.
     */
    public function status(Request $request, MetodoDownload $metodo): RedirectResponse
    {
        $status = $request->input('status');

        if (! in_array($status, [MetodoDownload::STATUS_ATIVO, MetodoDownload::STATUS_INATIVO], true)) {
            return back()->with('erro', 'Status inválido.');
        }

        $metodo->update(['status' => $status]);

        return back()->with('sucesso', 'Status do método alterado.');
    }

    /**
     * Exclui (soft delete) um método de download.
     */
    public function destroy(MetodoDownload $metodo): RedirectResponse
    {
        $this->exclusao->excluir($metodo);

        return redirect()->route('admin.metodos.index')
            ->with('sucesso', 'Método de download excluído.');
    }

    /**
     * Exibe a tela de gestão do ícone do método de download.
     */
    public function icone(MetodoDownload $metodo): View
    {
        return view('admin.metodos.icone', compact('metodo'));
    }

    /**
     * Envia (ou substitui) o ícone de um método de download.
     */
    public function enviarIcone(MetodoDownloadIconeRequest $request, MetodoDownload $metodo): RedirectResponse
    {
        $this->icones->salvarIcone($metodo, $request->file('icone'));

        return redirect()->back()->with('sucesso', 'Ícone do método atualizado com sucesso.');
    }

    /**
     * Remove o ícone do método de download.
     */
    public function removerIcone(MetodoDownload $metodo): RedirectResponse
    {
        $this->icones->removerIcone($metodo);

        return redirect()->back()->with('sucesso', 'Ícone do método removido.');
    }

    /**
     * Exibe o ícone do método servido pelo controller (usuários autenticados;
     * usado no passo de escolha do método do catálogo).
     */
    public function exibirIcone(MetodoDownload $metodo): Response
    {
        return $this->icones->exibirIcone($metodo);
    }

    /**
     * Extrai apenas os campos de dados do método.
     *
     * @return array<string, mixed>
     */
    private function dados(MetodoDownloadRequest $request): array
    {
        return [
            'nome' => $request->input('nome'),
            'valor' => $request->input('valor'),
            'status' => $request->input('status'),
            'ordem' => $request->integer('ordem'),
        ];
    }
}
