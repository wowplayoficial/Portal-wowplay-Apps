<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\EsqueciSenhaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RedefinirSenhaController;
use App\Http\Controllers\Auth\TrocarSenhaController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas públicas (sem autenticação)
|--------------------------------------------------------------------------
| Login, recuperação e redefinição de senha.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.entrar');

    Route::get('/esqueci-a-senha', [EsqueciSenhaController::class, 'showForm'])->name('senha.esqueci');
    Route::post('/esqueci-a-senha', [EsqueciSenhaController::class, 'enviar'])->name('senha.esqueci.enviar');

    Route::get('/redefinir-senha/{token}', [RedefinirSenhaController::class, 'showForm'])->name('senha.redefinir');
    Route::post('/redefinir-senha', [RedefinirSenhaController::class, 'salvar'])->name('senha.redefinir.salvar');
});

/*
|--------------------------------------------------------------------------
| Rotas autenticadas
|--------------------------------------------------------------------------
| Requerem sessão ativa. A troca de senha obrigatória é pré-requisito
| para as demais áreas quando a senha ainda é a padrão.
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/trocar-senha', [TrocarSenhaController::class, 'showForm'])->name('senha.trocar');
    Route::post('/trocar-senha', [TrocarSenhaController::class, 'salvar'])->name('senha.trocar.salvar');

    Route::middleware('deve.trocar.senha')->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');

        Route::middleware('admin')->group(function () {
            Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
        });
    });
});
