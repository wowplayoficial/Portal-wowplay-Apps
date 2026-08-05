<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RedefinirSenhaRequest;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class RedefinirSenhaController extends Controller
{
    /**
     * Exibe a tela de redefinição com o token recebido por e-mail.
     */
    public function showForm(string $token): View
    {
        return view('auth.redefinir-senha', [
            'token' => $token,
            'email' => request('email'),
        ]);
    }

    /**
     * Valida o token e define a nova senha, removendo a obrigatoriedade
     * de troca quando o usuário ainda a possuía.
     */
    public function salvar(RedefinirSenhaRequest $request): RedirectResponse
    {
        $status = Password::broker()->reset(
            [
                'email' => $request->email,
                'token' => $request->token,
                'password' => $request->senha,
                'password_confirmation' => $request->senha_confirmation,
            ],
            function (Usuario $usuario, string $senha) {
                $usuario->forceFill([
                    'senha_hash' => Hash::make($senha),
                    'deve_trocar_senha' => false,
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('sucesso', 'Senha redefinida com sucesso. Faça login com sua nova senha.')
            : back()->withErrors(['email' => 'O link de redefinição é inválido ou expirou.']);
    }
}
