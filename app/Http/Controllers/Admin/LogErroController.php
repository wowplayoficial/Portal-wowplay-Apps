<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogErro;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Consulta de logs de erros (FSD seções 12 e 19): lista registros com
 * filtros por nível e período e exibe os detalhes técnicos apenas nesta
 * área administrativa protegida. Acesso restrito ao administrador.
 */
class LogErroController extends Controller
{
    /**
     * Tela de consulta de logs de erros com os filtros aplicados.
     */
    public function index(Request $request): View
    {
        $filtros = $request->only(['nivel', 'data_inicio', 'data_fim']);

        $logs = LogErro::query()
            ->filtros($filtros)
            ->with('usuario')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $rotulosNiveis = LogErro::rotulosNiveis();

        return view('admin.logs.index', compact('filtros', 'logs', 'rotulosNiveis'));
    }
}
