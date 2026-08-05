<?php

namespace App\Providers;

use App\Models\Configuracao;
use App\Services\ConfiguracoesService;
use App\Services\ExclusaoService;
use App\Services\LogErroService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ConfiguracoesService::class);
        $this->app->singleton(LogErroService::class);
        $this->app->singleton(ExclusaoService::class);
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
            $servico = $this->app->make(ConfiguracoesService::class);

            $tempoSessao = $servico->getInt(
                Configuracao::CHAVE_TEMPO_SESSAO,
                (int) config('config.configuracoes_padrao.tempo_sessao', 60)
            );

            if ($tempoSessao > 0) {
                config(['session.lifetime' => $tempoSessao]);
            }
        } catch (\Throwable $e) {
            // Banco indisponível (ex.: primeira instalação): mantém o fallback.
        }
    }
}
