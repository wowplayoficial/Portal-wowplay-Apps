<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Bloqueia o acesso às telas do sistema enquanto o usuário autenticado
 * tiver senha padrão pendente de troca (deve_trocar_senha = 1).
 */
class DeveTrocarSenha
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->deve_trocar_senha) {
            return redirect()->route('senha.trocar');
        }

        return $next($request);
    }
}
