<?php

namespace App\Http\Controllers;

use App\Http\Requests\ComplementarRelatoRequest;
use App\Http\Requests\RelatoProblemaRequest;
use App\Models\Aplicativo;
use App\Models\RelatoProblema;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Fluxo de relatos de problemas pelo usuário (FSD seções 12, 13 e 14):
 * envio de problema vinculado a um aplicativo, listagem "Meus relatos" e
 * complemento da descrição do próprio relato enquanto o status é "Aberto".
 * O usuário visualiza apenas os próprios relatos.
 */
class RelatoProblemaController extends Controller
{
    /**
     * Lista os relatos do usuário autenticado, com status e respostas.
     */
    public function meusRelatos(): View
    {
        $relatos = RelatoProblema::query()
            ->with(['aplicativo' => fn ($q) => $q->withTrashed()])
            ->doUsuario(auth()->id())
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('relatos.meus-relatos', compact('relatos'));
    }

    /**
     * Exibe o formulário de envio de problema para um aplicativo ativo.
     */
    public function criar(Aplicativo $aplicativo): View
    {
        if ($aplicativo->status !== Aplicativo::STATUS_ATIVO) {
            abort(404);
        }

        $relato = new RelatoProblema([
            'aplicativo_id' => $aplicativo->id,
            'status' => RelatoProblema::STATUS_ABERTO,
        ]);

        return view('relatos.enviar', compact('aplicativo', 'relato'));
    }

    /**
     * Registra um novo relato com status "Aberto", sempre vinculado ao
     * usuário autenticado.
     */
    public function enviar(RelatoProblemaRequest $request, Aplicativo $aplicativo): RedirectResponse
    {
        if ($aplicativo->status !== Aplicativo::STATUS_ATIVO) {
            abort(404);
        }

        RelatoProblema::create([
            'aplicativo_id' => $aplicativo->id,
            'usuario_id' => $request->user()->id,
            'descricao' => trim($request->input('descricao')),
            'status' => RelatoProblema::STATUS_ABERTO,
        ]);

        return redirect()->route('relatos.meus')
            ->with('sucesso', 'Problema enviado com sucesso.');
    }

    /**
     * Complementa a descrição de um relato do próprio usuário. Permitido
     * apenas enquanto o status for "Aberto".
     */
    public function complementar(ComplementarRelatoRequest $request, RelatoProblema $relato): RedirectResponse
    {
        if ($relato->usuario_id !== $request->user()->id) {
            return back()->with('erro', 'Você só pode complementar seus próprios relatos.');
        }

        if ($relato->status !== RelatoProblema::STATUS_ABERTO) {
            return back()->with('erro', 'Este relato não está mais aberto para complementos.');
        }

        $relato->complementar($request->input('complemento'));
        $relato->save();

        return back()->with('sucesso', 'Relato complementado com sucesso.');
    }
}
