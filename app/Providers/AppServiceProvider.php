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
     * Aplica o tempo de sessão e o nome do sistema das configurações
     * globais (com fallback para os valores padrão em config/config.php),
     * fazendo com que as alterações da tela de configurações reflitam no
     * sistema imediatamente no próximo request.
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

            $nomeSistema = $servico->get(Configuracao::CHAVE_NOME_SISTEMA);

            if ($nomeSistema !== null && $nomeSistema !== '') {
                config(['app.name' => $nomeSistema]);
            }
        } catch (\Throwable $e) {
            // Banco indisponível (ex.: primeira instalação): mantém o fallback.
        }
    }
}
