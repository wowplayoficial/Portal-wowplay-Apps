<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\EsqueciSenhaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class EsqueciSenhaController extends Controller
{
    /**
     * Exibe a tela de solicitação de recuperação de senha.
     */
    public function showForm(): View
    {
        return view('auth.esqueci-senha');
    }

    /**
     * Envia o link de recuperação. A mensagem exibida é genérica para
     * não revelar quais e-mails estão cadastrados (segurança).
     */
    public function enviar(EsqueciSenhaRequest $request): RedirectResponse
    {
        Password::broker()->sendResetLink($request->only('email'));

        return back()->with('sucesso', 'Se o e-mail informado estiver cadastrado, enviaremos as instruções para redefinir sua senha.');
    }
}
