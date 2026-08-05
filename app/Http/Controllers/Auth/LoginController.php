<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\Configuracao;
use App\Models\Usuario;
use App\Services\ConfiguracoesService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Exibe a tela de login.
     */
    public function showForm(): View
    {
        return view('auth.login');
    }

    /**
     * Autentica o usuário, aplicando bloqueio por tentativas e troca
     * obrigatória de senha quando aplicável.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $usuario = Usuario::where('email', $request->email)->first();

        if (! $usuario) {
            return back()->with('erro', 'Credenciais inválidas.');
        }

        if (! $usuario->estaAtivo()) {
            return back()->with('erro', 'Conta inativa.');
        }

        if ($usuario->estaBloqueado()) {
            return back()->with('erro', 'Acesso bloqueado temporariamente. Tente novamente mais tarde.');
        }

        if (Hash::check($request->senha, $usuario->senha_hash)) {
            $usuario->forceFill([
                'tentativas_login' => 0,
                'bloqueado_ate' => null,
                'ultimo_login_em' => now(),
            ])->save();

            Auth::login($usuario);
            $request->session()->regenerate();

            if ($usuario->deve_trocar_senha) {
                return redirect()->route('senha.trocar')
                    ->with('aviso', 'Antes de continuar, defina sua nova senha.');
            }

            return redirect()->intended(route('home'));
        }

        $limite = app(ConfiguracoesService::class)->getInt(
            Configuracao::CHAVE_LIMITE_TENTATIVAS_LOGIN,
            (int) config('config.configuracoes_padrao.limite_tentativas_login', 5)
        );

        $novasTentativas = $usuario->tentativas_login + 1;
        $usuario->forceFill(['tentativas_login' => $novasTentativas])->save();

        if ($novasTentativas >= $limite) {
            $minutos = (int) config('config.tecnicos.bloqueio_login_minutos', 15);

            $usuario->forceFill([
                'tentativas_login' => 0,
                'bloqueado_ate' => now()->addMinutes($minutos),
            ])->save();

            return back()->with('erro', 'Acesso bloqueado temporariamente. Tente novamente mais tarde.');
        }

        return back()->with('erro', 'Credenciais inválidas.');
    }

    /**
     * Encerra a sessão do usuário.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
