<?php

namespace App\Http\Controllers;

use App\Models\Utilidade;
use App\Services\UtilidadeImagemService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller para exibição do catálogo de Utilidades (Aplicativos e Painéis)
 * para os usuários autenticados.
 */
class UtilidadeController extends Controller
{
    /**
     * Exibe a página de Utilidades com abas (Aplicativos e Painéis) e busca em tempo real.
     */
    public function index(Request $request): View
    {
        $busca = trim((string) $request->input('busca', ''));
        $abaAtiva = trim((string) $request->input('aba', 'aplicativo'));

        $query = Utilidade::query()
            ->ativo()
            ->orderBy('ordem')
            ->orderBy('titulo');

        if ($busca !== '') {
            $query->where(function ($q) use ($busca) {
                $termo = "%{$busca}%";
                $q->where('titulo', 'like', $termo)
                  ->orWhere('descricao', 'like', $termo);
            });
        }

        $todasUtilidades = $query->get();

        $aplicativos = $todasUtilidades->where('tipo', Utilidade::TIPO_APLICATIVO);
        $paineis = $todasUtilidades->where('tipo', Utilidade::TIPO_PAINEL);

        return view('utilidades.index', compact(
            'todasUtilidades',
            'aplicativos',
            'paineis',
            'busca',
            'abaAtiva'
        ));
    }

    /**
     * Exibe o ícone/imagem da utilidade servido via controller protegido.
     */
    public function exibirImagem(Utilidade $utilidade, UtilidadeImagemService $imagemService): Response
    {
        return $imagemService->exibirImagem($utilidade);
    }
}
