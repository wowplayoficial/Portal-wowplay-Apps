<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aplicativo;
use App\Models\Download;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Models\Usuario;
use App\Services\ExportacaoCsvService;
use App\Services\RelatorioService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Relatório de downloads (FSD seções 12 e 22): histórico completo e
 * agregados (aplicativos mais baixados, downloads por usuário, por
 * plataforma e por método) com filtros opcionais de período, plataforma,
 * método, usuário e aplicativo. Acesso restrito ao administrador.
 */
class RelatorioController extends Controller
{
    public function __construct(private RelatorioService $relatorios)
    {
    }

    /**
     * Exibe o relatório de downloads com os filtros aplicados.
     */
    public function index(Request $request): View
    {
        $filtros = $request->only([
            'data_inicio',
            'data_fim',
            'plataforma',
            'metodo',
            'usuario',
            'aplicativo',
        ]);

        $historico = Download::query()
            ->filtros($filtros)
            ->with([
                'usuario',
                'plataforma',
                'aplicativo' => fn ($q) => $q->withTrashed(),
            ])
            ->orderByDesc('realizado_em')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $total = $this->relatorios->totalDownloads($filtros);
        $maisBaixados = $this->relatorios->maisBaixados($filtros);
        $porUsuario = $this->relatorios->downloadsPorUsuario($filtros);
        $porPlataforma = $this->relatorios->downloadsPorPlataforma($filtros);
        $porMetodo = $this->relatorios->downloadsPorMetodo($filtros);

        $aplicativos = Aplicativo::query()->withTrashed()->orderBy('nome')->get();
        $usuarios = Usuario::query()->orderBy('nome')->get();
        $plataformas = Plataforma::query()->orderBy('nome')->get();
        $rotulosMetodos = LinkDownload::rotulosMetodos();

        return view('admin.relatorios.index', compact(
            'filtros',
            'historico',
            'total',
            'maisBaixados',
            'porUsuario',
            'porPlataforma',
            'porMetodo',
            'aplicativos',
            'usuarios',
            'plataformas',
            'rotulosMetodos'
        ));
    }

    /**
     * Exporta o histórico de downloads em CSV com os mesmos filtros
     * aplicados na tela do relatório.
     */
    public function exportar(Request $request, ExportacaoCsvService $exportacao): StreamedResponse
    {
        return $exportacao->downloads($request->only([
            'data_inicio',
            'data_fim',
            'plataforma',
            'metodo',
            'usuario',
            'aplicativo',
        ]));
    }
}
