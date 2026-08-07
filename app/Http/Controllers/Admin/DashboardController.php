<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aplicativo;
use App\Models\Download;
use App\Models\Usuario;
use App\Services\RelatorioService;
use Illuminate\View\View;

/**
 * Painel administrativo (FSD seção 12): indicadores gerais do sistema
 * (quantidade de aplicativos, quantidade de usuários, total de downloads
 * e aplicativos mais utilizados) e acesso às demais telas administrativas.
 */
class DashboardController extends Controller
{
    public function __construct(private RelatorioService $relatorios)
    {
    }

    public function index(): View
    {
        $totalAplicativos = Aplicativo::count();
        $totalUsuarios = Usuario::count();
        $totalDownloads = Download::count();
        $maisUtilizados = $this->relatorios->maisBaixados([], 5);

        return view('admin.dashboard', compact(
            'totalAplicativos',
            'totalUsuarios',
            'totalDownloads',
            'maisUtilizados'
        ));
    }
}
