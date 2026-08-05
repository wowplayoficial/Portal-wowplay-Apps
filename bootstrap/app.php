<?php

use App\Http\Middleware\DeveTrocarSenha;
use App\Http\Middleware\SomenteAdministrador;
use App\Services\LogErroService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Não autenticados são direcionados ao login.
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Autenticados que acessam telas de convidado vão para a home.
        $middleware->redirectUsersTo(fn () => route('home'));

        $middleware->alias([
            'admin' => SomenteAdministrador::class,
            'deve.trocar.senha' => DeveTrocarSenha::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Registra as exceções reportadas no log de erros (tabela logs_erros),
        // com contingência em arquivo quando o banco estiver indisponível.
        // Exceções HTTP e de validação já são filtradas pelo próprio handler.
        $exceptions->reportable(function (Throwable $erro) {
            try {
                app(LogErroService::class)->registrarExcecao($erro);
            } catch (Throwable) {
                // O registro do log nunca pode interromper a aplicação.
            }
        });
    })->create();
