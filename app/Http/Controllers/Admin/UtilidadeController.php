<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UtilidadeRequest;
use App\Models\Utilidade;
use App\Services\ExclusaoService;
use App\Services\UtilidadeImagemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestão administrativa de Utilidades (Aplicativos e Painéis).
 */
class UtilidadeController extends Controller
{
    public function __construct(
        private readonly ExclusaoService $exclusao,
        private readonly UtilidadeImagemService $imagemService
    ) {
    }

    /**
     * Lista todas as utilidades com filtros e formulário de cadastro/edição.
     */
    public function index(Request $request): View
    {
        $busca = trim((string) $request->input('busca', ''));
        $filtroTipo = trim((string) $request->input('tipo', ''));
        $filtroStatus = trim((string) $request->input('status', ''));

        $query = Utilidade::query()
            ->orderBy('tipo')
            ->orderBy('ordem')
            ->orderBy('titulo');

        $query->filtros([
            'busca' => $busca,
            'tipo' => $filtroTipo,
            'status' => $filtroStatus,
        ]);

        $utilidades = $query->paginate(20)->withQueryString();

        $editarId = $request->integer('editar');
        $utilidadeParaEditar = null;
        if ($editarId > 0) {
            $utilidadeParaEditar = Utilidade::find($editarId);
        }

        return view('admin.utilidades.index', compact(
            'utilidades',
            'utilidadeParaEditar',
            'busca',
            'filtroTipo',
            'filtroStatus'
        ));
    }

    /**
     * Cadastra uma nova utilidade com imagem opcional.
     */
    public function store(UtilidadeRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        $arquivoImagem = $request->file('imagem');
        unset($dados['imagem']);

        $dados['ordem'] = $dados['ordem'] ?? 0;

        $utilidade = Utilidade::create($dados);

        if ($arquivoImagem) {
            $this->imagemService->salvarImagem($utilidade, $arquivoImagem);
        }

        return redirect()->route('admin.utilidades.index')
            ->with('sucesso', "Utilidade \"{$utilidade->titulo}\" cadastrada com sucesso.");
    }

    /**
     * Atualiza uma utilidade existente.
     */
    public function update(UtilidadeRequest $request, Utilidade $utilidade): RedirectResponse
    {
        $dados = $request->validated();
        $arquivoImagem = $request->file('imagem');
        unset($dados['imagem']);

        $dados['ordem'] = $dados['ordem'] ?? 0;

        $utilidade->update($dados);

        if ($arquivoImagem) {
            $this->imagemService->salvarImagem($utilidade, $arquivoImagem);
        }

        return redirect()->route('admin.utilidades.index')
            ->with('sucesso', "Utilidade \"{$utilidade->titulo}\" atualizada com sucesso.");
    }

    /**
     * Remove a imagem da utilidade.
     */
    public function removerImagem(Utilidade $utilidade): RedirectResponse
    {
        $this->imagemService->removerImagem($utilidade);

        return back()->with('sucesso', 'Imagem da utilidade removida com sucesso.');
    }

    /**
     * Alterna o status (ativo/inativo) da utilidade.
     */
    public function status(Utilidade $utilidade): RedirectResponse
    {
        $novoStatus = $utilidade->status === Utilidade::STATUS_ATIVO
            ? Utilidade::STATUS_INATIVO
            : Utilidade::STATUS_ATIVO;

        $utilidade->update(['status' => $novoStatus]);

        return back()->with('sucesso', "Status de \"{$utilidade->titulo}\" alterado para {$novoStatus}.");
    }

    /**
     * Remove uma utilidade via soft delete.
     */
    public function destroy(Utilidade $utilidade): RedirectResponse
    {
        $titulo = $utilidade->titulo;
        $this->exclusao->excluir($utilidade);

        return redirect()->route('admin.utilidades.index')
            ->with('sucesso', "Utilidade \"{$titulo}\" removida com sucesso.");
    }
}
