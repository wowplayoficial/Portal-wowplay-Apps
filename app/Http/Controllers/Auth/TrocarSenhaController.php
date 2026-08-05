<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrocarSenhaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class TrocarSenhaController extends Controller
{
    /**
     * Exibe a tela de troca de senha (obrigatória no primeiro acesso).
     */
    public function showForm(): View
    {
        return view('auth.trocar-senha');
    }

    /**
     * Valida a senha atual e define a nova senha, removendo a flag de
     * troca obrigatória após a confirmação.
     */
    public function salvar(TrocarSenhaRequest $request): RedirectResponse
    {
        $usuario = Auth::user();

        if (! Hash::check($request->senha_atual, $usuario->senha_hash)) {
            return back()->withErrors(['senha_atual' => 'A senha atual está incorreta.']);
        }

        if (Hash::check($request->nova_senha, $usuario->senha_hash)) {
            return back()->withErrors(['nova_senha' => 'A nova senha não pode ser igual à senha atual.']);
        }

        $usuario->forceFill([
            'senha_hash' => Hash::make($request->nova_senha),
            'deve_trocar_senha' => false,
            'updated_by' => $usuario->id,
        ])->save();

        return redirect()->route('home')->with('sucesso', 'Senha alterada com sucesso.');
    }
}
