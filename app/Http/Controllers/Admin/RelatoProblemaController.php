<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RelatoProblemaRespostaRequest;
use App\Models\Aplicativo;
use App\Models\RelatoProblema;
use App\Services\ExclusaoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestão administrativa de relatos de problemas (FSD seções 12 e 14):
 * visualização de todos os relatos com filtros (status, aplicativo e
 * período), resposta e alteração de status apenas por administrador.
 */
class RelatoProblemaController extends Controller
{
    public function __construct(private ExclusaoService $exclusao)
    {
    }

    /**
     * Lista todos os relatos com filtros de status, aplicativo e período.
     */
    public function index(Request $request): View
    {
        $filtros = $request->only(['status', 'aplicativo', 'data_inicio', 'data_fim']);

        $relatos = RelatoProblema::query()
            ->with(['aplicativo' => fn ($q) => $q->withTrashed(), 'usuario', 'respondidoPor'])
            ->filtros($filtros)
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $aplicativos = Aplicativo::query()->withTrashed()->orderBy('nome')->get();

        return view('admin.relatos.index', compact('relatos', 'aplicativos', 'filtros'));
    }

    /**
     * Exibe o formulário de resposta/status de um relato.
     */
    public function responder(RelatoProblema $relato): View
    {
        $relato->load(['aplicativo' => fn ($q) => $q->withTrashed(), 'usuario']);

        return view('admin.relatos.responder', compact('relato'));
    }

    /**
     * Salva a resposta e/ou o novo status do relato. Apenas administrador;
     * o status segue a sequência Aberto → Em análise → Resolvido (sem
     * retrocesso, podendo manter o status atual).
     */
    public function atualizar(RelatoProblemaRespostaRequest $request, RelatoProblema $relato): RedirectResponse
    {
        $novoStatus = $request->input('status');

        if (! $relato->podeAvancarPara($novoStatus)) {
            return back()->with('erro', 'Não é possível retroceder o status do relato.');
        }

        $dados = [
            'status' => $novoStatus,
        ];

        if ($relato->status !== $novoStatus || $request->filled('resposta')) {
            $dados['resposta'] = $request->input('resposta');
            $dados['respondido_por'] = $request->user()->id;
            $dados['respondido_em'] = now();
        }

        $relato->update($dados);

        return redirect()->route('admin.relatos.index')
            ->with('sucesso', 'Resposta salva e status do relato atualizado.');
    }

    /**
     * Exclui (soft delete) um relato.
     */
    public function destroy(RelatoProblema $relato): RedirectResponse
    {
        $this->exclusao->excluir($relato);

        return redirect()->route('admin.relatos.index')
            ->with('sucesso', 'Relato excluído.');
    }
}
