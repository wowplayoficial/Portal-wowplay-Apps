<?php

use App\Http\Controllers\Admin\AplicativoController;
use App\Http\Controllers\Admin\ConfiguracaoController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ImagemAplicativoController;
use App\Http\Controllers\Admin\ImportacaoController;
use App\Http\Controllers\Admin\LinkDownloadController;
use App\Http\Controllers\Admin\LogErroController;
use App\Http\Controllers\Admin\MetodoDownloadController;
use App\Http\Controllers\Admin\PlataformaController;
use App\Http\Controllers\Admin\RelatorioController;
use App\Http\Controllers\Admin\RelatoProblemaController as RelatoProblemaAdminController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\UtilidadeController as UtilidadeAdminController;
use App\Http\Controllers\Admin\VideoTutorialController;
use App\Http\Controllers\Auth\EsqueciSenhaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RedefinirSenhaController;
use App\Http\Controllers\Auth\TrocarSenhaController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\RelatoProblemaController;
use App\Http\Controllers\UtilidadeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas públicas (sem autenticação)
|--------------------------------------------------------------------------
| Login, recuperação e redefinição de senha.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:30,1')->name('login.entrar');

    Route::get('/esqueci-a-senha', [EsqueciSenhaController::class, 'showForm'])->name('senha.esqueci');
    Route::post('/esqueci-a-senha', [EsqueciSenhaController::class, 'enviar'])->middleware('throttle:30,1')->name('senha.esqueci.enviar');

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

    Route::get('/logo', [ConfiguracaoController::class, 'exibirLogo'])->name('configuracoes.logo');

    Route::middleware('deve.trocar.senha')->group(function () {
        Route::get('/', [CatalogoController::class, 'index'])->name('home');
        Route::get('/aplicativos/{aplicativo}', [CatalogoController::class, 'detalhe'])->name('catalogo.detalhe');
        Route::get('/aplicativos/{aplicativo}/plataforma/{plataforma}', [CatalogoController::class, 'escolherMetodo'])->name('catalogo.stepper.metodo');
        Route::post('/aplicativos/{aplicativo}/baixar', [DownloadController::class, 'baixar'])->name('catalogo.baixar');
        Route::post('/aplicativos/{aplicativo}/baixar/direto', [DownloadController::class, 'baixarDireto'])->name('catalogo.baixar.direto');

        Route::get('/relatos', [RelatoProblemaController::class, 'meusRelatos'])->name('relatos.meus');
        Route::get('/aplicativos/{aplicativo}/relatar', [RelatoProblemaController::class, 'criar'])->name('relatos.criar');
        Route::post('/aplicativos/{aplicativo}/relatos', [RelatoProblemaController::class, 'enviar'])->name('relatos.enviar');
        Route::post('/relatos/{relato}/complementar', [RelatoProblemaController::class, 'complementar'])->name('relatos.complementar');

        Route::get('/imagens/{imagem}', [ImagemAplicativoController::class, 'exibir'])->name('imagens.exibir');

        Route::get('/tutoriais', [VideoTutorialController::class, 'index'])->name('tutoriais.index');

        Route::get('/utilidades', [UtilidadeController::class, 'index'])->name('utilidades.index');
        Route::get('/utilidades/{utilidade}/imagem', [UtilidadeController::class, 'exibirImagem'])->name('utilidades.imagem');

        Route::get('/plataformas/{plataforma}/icone', [PlataformaController::class, 'exibirIcone'])->name('plataformas.icone');

        Route::get('/metodos/{metodo}/icone', [MetodoDownloadController::class, 'exibirIcone'])->name('metodos.icone');

        Route::middleware('admin')->group(function () {
            Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');

            Route::prefix('admin/relatorios')->name('admin.relatorios.')->group(function () {
                Route::get('/', [RelatorioController::class, 'index'])->name('index');
                Route::get('/exportar', [RelatorioController::class, 'exportar'])->name('exportar');
            });

            Route::prefix('admin/importacoes')->name('admin.importacoes.')->group(function () {
                Route::get('/', [ImportacaoController::class, 'index'])->name('index');
                Route::get('/modelo', [ImportacaoController::class, 'modelo'])->name('modelo');
                Route::post('/', [ImportacaoController::class, 'importar'])->name('importar');
            });

            Route::prefix('admin/aplicativos')->name('admin.aplicativos.')->group(function () {
                Route::get('/', [AplicativoController::class, 'index'])->name('index');
                Route::get('/exportar', [AplicativoController::class, 'exportar'])->name('exportar');
                Route::get('/novo', [AplicativoController::class, 'create'])->name('create');
                Route::post('/', [AplicativoController::class, 'store'])->name('store');
                Route::get('/{aplicativo}/editar', [AplicativoController::class, 'edit'])->name('edit');
                Route::put('/{aplicativo}', [AplicativoController::class, 'update'])->name('update');
                Route::patch('/{aplicativo}/status', [AplicativoController::class, 'status'])->name('status');
                Route::delete('/{aplicativo}', [AplicativoController::class, 'destroy'])->name('destroy');

                Route::get('/{aplicativo}/links', [LinkDownloadController::class, 'index'])->name('links');
                Route::post('/{aplicativo}/links', [LinkDownloadController::class, 'store'])->name('links.store');
                Route::post('/{aplicativo}/links/reordenar', [LinkDownloadController::class, 'reordenar'])->name('links.reordenar');
                Route::get('/{aplicativo}/imagens', [ImagemAplicativoController::class, 'index'])->name('imagens');
                Route::post('/{aplicativo}/imagens', [ImagemAplicativoController::class, 'store'])->name('imagens.store');
            });

            Route::prefix('admin/links')->name('admin.links.')->group(function () {
                Route::put('/{link}', [LinkDownloadController::class, 'update'])->name('update');
                Route::patch('/{link}/status', [LinkDownloadController::class, 'status'])->name('status');
                Route::delete('/{link}', [LinkDownloadController::class, 'destroy'])->name('destroy');
            });

            Route::prefix('admin/imagens')->name('admin.imagens.')->group(function () {
                Route::delete('/{imagem}', [ImagemAplicativoController::class, 'destroy'])->name('destroy');
            });

            Route::prefix('admin/usuarios')->name('admin.usuarios.')->group(function () {
                Route::get('/', [UsuarioController::class, 'index'])->name('index');
                Route::get('/exportar', [UsuarioController::class, 'exportar'])->name('exportar');
                Route::get('/novo', [UsuarioController::class, 'create'])->name('create');
                Route::post('/', [UsuarioController::class, 'store'])->name('store');
                Route::get('/{usuario}/editar', [UsuarioController::class, 'edit'])->name('edit');
                Route::put('/{usuario}', [UsuarioController::class, 'update'])->name('update');
                Route::patch('/{usuario}/status', [UsuarioController::class, 'status'])->name('status');
                Route::delete('/{usuario}', [UsuarioController::class, 'destroy'])->name('destroy');
                Route::get('/{usuario}/redefinir-senha', [UsuarioController::class, 'formRedefinirSenha'])->name('redefinir-senha');
                Route::patch('/{usuario}/redefinir-senha', [UsuarioController::class, 'redefinirSenha'])->name('redefinir-senha.salvar');
            });

            Route::prefix('admin/relatos')->name('admin.relatos.')->group(function () {
                Route::get('/', [RelatoProblemaAdminController::class, 'index'])->name('index');
                Route::get('/{relato}/responder', [RelatoProblemaAdminController::class, 'responder'])->name('responder');
                Route::put('/{relato}', [RelatoProblemaAdminController::class, 'atualizar'])->name('atualizar');
                Route::delete('/{relato}', [RelatoProblemaAdminController::class, 'destroy'])->name('destroy');
            });

            Route::prefix('admin/configuracoes')->name('admin.configuracoes.')->group(function () {
                Route::get('/', [ConfiguracaoController::class, 'index'])->name('index');
                Route::put('/', [ConfiguracaoController::class, 'salvar'])->name('salvar');
                Route::post('/logo', [ConfiguracaoController::class, 'enviarLogo'])->name('logo.enviar');
                Route::delete('/logo', [ConfiguracaoController::class, 'removerLogo'])->name('logo.remover');

                // Backup Completo do Sistema (Banco de dados + Mídias/Imagens/Logos)
                Route::prefix('backup')->name('backup.')->group(function () {
                    Route::get('/download', [\App\Http\Controllers\Admin\BackupController::class, 'download'])->name('download');
                    Route::get('/download-json', [\App\Http\Controllers\Admin\BackupController::class, 'downloadJson'])->name('download-json');
                    Route::post('/restaurar', [\App\Http\Controllers\Admin\BackupController::class, 'restaurar'])->name('restaurar');
                });
            });

            // Atalho de rota para Backup do Sistema
            Route::get('admin/backup', function () {
                return redirect()->route('admin.configuracoes.index') . '#backup';
            })->name('admin.backup.index');

            Route::prefix('admin/plataformas')->name('admin.plataformas.')->group(function () {
                Route::get('/', [PlataformaController::class, 'index'])->name('index');
                Route::post('/{plataforma}/icone', [PlataformaController::class, 'enviarIcone'])->name('icone.enviar');
                Route::delete('/{plataforma}/icone', [PlataformaController::class, 'removerIcone'])->name('icone.remover');
            });

            Route::prefix('admin/metodos')->name('admin.metodos.')->group(function () {
                Route::get('/', [MetodoDownloadController::class, 'index'])->name('index');
                Route::post('/', [MetodoDownloadController::class, 'store'])->name('store');
                Route::put('/{metodo}', [MetodoDownloadController::class, 'update'])->name('update');
                Route::patch('/{metodo}/status', [MetodoDownloadController::class, 'status'])->name('status');
                Route::delete('/{metodo}', [MetodoDownloadController::class, 'destroy'])->name('destroy');
                Route::get('/{metodo}/icone', [MetodoDownloadController::class, 'icone'])->name('icone');
                Route::post('/{metodo}/icone', [MetodoDownloadController::class, 'enviarIcone'])->name('icone.enviar');
                Route::delete('/{metodo}/icone', [MetodoDownloadController::class, 'removerIcone'])->name('icone.remover');
            });

            Route::prefix('admin/tutoriais')->name('admin.tutoriais.')->group(function () {
                Route::get('/', [VideoTutorialController::class, 'index'])->name('index');
                Route::post('/', [VideoTutorialController::class, 'store'])->name('store');
                Route::put('/{tutorial}', [VideoTutorialController::class, 'update'])->name('update');
                Route::patch('/{tutorial}/status', [VideoTutorialController::class, 'status'])->name('status');
                Route::delete('/{tutorial}', [VideoTutorialController::class, 'destroy'])->name('destroy');
            });

            Route::prefix('admin/utilidades')->name('admin.utilidades.')->group(function () {
                Route::get('/', [UtilidadeAdminController::class, 'index'])->name('index');
                Route::post('/', [UtilidadeAdminController::class, 'store'])->name('store');
                Route::put('/{utilidade}', [UtilidadeAdminController::class, 'update'])->name('update');
                Route::patch('/{utilidade}/status', [UtilidadeAdminController::class, 'status'])->name('status');
                Route::delete('/{utilidade}/imagem', [UtilidadeAdminController::class, 'removerImagem'])->name('imagem.remover');
                Route::delete('/{utilidade}', [UtilidadeAdminController::class, 'destroy'])->name('destroy');
            });

            Route::prefix('admin/logs')->name('admin.logs.')->group(function () {
                Route::get('/', [LogErroController::class, 'index'])->name('index');
            });
        });
    });
});
