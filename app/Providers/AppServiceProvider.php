<?php

namespace App\Providers;

use App\Models\Configuracao;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * Aplica o tempo de sessão da configuração global `tempo_sessao`
     * (com fallback para o valor padrão em config/config.php).
     */
    public function boot(): void
    {
        try {
            $tempoSessao = (int) Configuracao::valor(
                Configuracao::CHAVE_TEMPO_SESSAO,
                (string) config('config.configuracoes_padrao.tempo_sessao', 60)
            );

            if ($tempoSessao > 0) {
                config(['session.lifetime' => $tempoSessao]);
            }
        } catch (\Throwable $e) {
            // Banco indisponível (ex.: primeira instalação): mantém o fallback.
        }
    }
}
