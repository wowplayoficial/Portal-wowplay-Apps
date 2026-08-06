<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LinkDownloadRequest;
use App\Models\Aplicativo;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Services\ExclusaoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestão administrativa dos links de download dos aplicativos
 * (FSD seções 12 e 13).
 */
class LinkDownloadController extends Controller
{
    public function __construct(private ExclusaoService $exclusao)
    {
    }

    /**
     * Tela de gestão de links de um aplicativo. Aceita o parâmetro
     * opcional `editar` para carregar um link no formulário de edição.
     */
    public function index(Request $request, Aplicativo $aplicativo): View
    {
        $aplicativo->load('plataformas');

        $links = $aplicativo->linksDownload()
            ->with('plataforma')
            ->orderBy('ordem')
            ->orderBy('id')
            ->get();

        $plataformas = Plataforma::orderBy('nome')->get();

        $novoLink = new LinkDownload([
            'status' => LinkDownload::STATUS_ATIVO,
            'plataforma_id' => $aplicativo->plataformas->first()?->id,
        ]);

        $linkParaEditar = null;
        $editarId = $request->integer('editar');

        if ($editarId > 0) {
            $linkParaEditar = $aplicativo->linksDownload()->find($editarId);
        }

        return view('admin.aplicativos.links', compact('aplicativo', 'links', 'plataformas', 'novoLink', 'linkParaEditar'));
    }

    /**
     * Cadastra um novo link de download para o aplicativo.
     */
    public function store(LinkDownloadRequest $request, Aplicativo $aplicativo): RedirectResponse
    {
        $aplicativo->linksDownload()->create($this->dados($request));

        return redirect()->route('admin.aplicativos.links', $aplicativo)
            ->with('sucesso', 'Link cadastrado com sucesso.');
    }

    /**
     * Atualiza os dados de um link de download.
     */
    public function update(LinkDownloadRequest $request, LinkDownload $link): RedirectResponse
    {
        $link->update($this->dados($request));

        return redirect()->route('admin.aplicativos.links', $link->aplicativo_id)
            ->with('sucesso', 'Link atualizado com sucesso.');
    }

    /**
     * Ativa ou desativa um link de download.
     */
    public function status(Request $request, LinkDownload $link): RedirectResponse
    {
        $status = $request->input('status');

        if (! in_array($status, [LinkDownload::STATUS_ATIVO, LinkDownload::STATUS_INATIVO], true)) {
            return back()->with('erro', 'Status inválido.');
        }

        $link->update(['status' => $status]);

        return back()->with('sucesso', 'Status do link alterado.');
    }

    /**
     * Exclui (soft delete) um link de download.
     */
    public function destroy(LinkDownload $link): RedirectResponse
    {
        $aplicativoId = $link->aplicativo_id;
        $this->exclusao->excluir($link);

        return redirect()->route('admin.aplicativos.links', $aplicativoId)
            ->with('sucesso', 'Link excluído.');
    }

    /**
     * Extrai apenas os campos de dados do link.
     *
     * @return array<string, mixed>
     */
    private function dados(LinkDownloadRequest $request): array
    {
        return [
            'plataforma_id' => $request->integer('plataforma_id'),
            'metodo' => $request->input('metodo'),
            'url' => $request->input('url'),
            'status' => $request->input('status'),
            'ordem' => $request->integer('ordem'),
        ];
    }
}
