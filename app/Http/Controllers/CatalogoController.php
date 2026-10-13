<?php

namespace App\Http\Controllers;

use App\Models\Aplicativo;
use App\Models\MetodoDownload;
use App\Models\Plataforma;
use App\Services\MarkdownService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Catálogo público de aplicativos (FSD seção 12): home do catálogo com
 * busca e ordenações, e página de detalhes com descrição em Markdown leve.
 * Apenas aplicativos ativos são exibidos.
 */
class CatalogoController extends Controller
{
    public function __construct(private MarkdownService $markdown)
    {
    }

    /**
     * Home do catálogo: aplicativos ativos com ranking de downloads, fileira
     * com todos os aplicativos cadastrados e resultados filtrados por
     * busca/ordenação.
     */
    public function index(Request $request): View
    {
        $busca = trim((string) $request->query('busca', ''));
        $ordenacao = $request->query('ordenacao');
        $ordenacaoValida = in_array($ordenacao, ['alfa', 'ranking'], true);

        // Navegação padrão: ranking de downloads e todos os aplicativos ativos.
        $maisBaixados = Aplicativo::ativo()
            ->with('imagens')
            ->withCount('downloads')
            ->orderByDesc('downloads_count')
            ->orderBy('nome')
            ->get();

        $todosAplicativos = Aplicativo::ativo()
            ->with('imagens')
            ->orderBy('nome')
            ->get();

        // Resultados filtrados quando há busca ou ordenação explícita.
        $resultados = null;

        if ($busca !== '' || $ordenacaoValida) {
            $resultados = Aplicativo::ativo()
                ->with(['categorias', 'imagens'])
                ->withCount('downloads')
                ->filtros(['busca' => $busca])
                ->when(
                    $ordenacao === 'alfa',
                    fn ($q) => $q->orderBy('nome')
                )
                ->when(
                    $ordenacao === 'ranking',
                    fn ($q) => $q->orderByDesc('downloads_count')->orderBy('nome')
                )
                ->get();
        }

        return view('catalogo.index', compact('todosAplicativos', 'maisBaixados', 'resultados', 'busca', 'ordenacao'));
    }

    /**
     * Página de detalhes de um aplicativo ativo (Passo 2 do fluxo stepper):
     * informações do aplicativo e escolha da plataforma. Aplicativos inativos
     * não são acessíveis pelo catálogo (retornam 404).
     */
    public function detalhe(Aplicativo $aplicativo): View
    {
        if ($aplicativo->status !== Aplicativo::STATUS_ATIVO) {
            abort(404);
        }

        $aplicativo->load([
            'categorias',
            'plataformas',
            'imagens',
            'linksDownload' => fn ($q) => $q->ativo()->with('plataforma')->orderBy('ordem')->orderBy('id'),
        ]);

        $descricaoHtml = $this->markdown->paraHtml($aplicativo->descricao ?? '');

        return view('catalogo.detalhe', compact('aplicativo', 'descricaoHtml'));
    }

    /**
     * Passo 2 do fluxo de download (stepper): exibe os métodos de download
     * ativos disponíveis para a plataforma escolhida no passo 1. A plataforma
     * precisa ser compatível com o aplicativo; o registro do download
     * acontece na confirmação (POST), antes do redirecionamento externo.
     */
    public function escolherMetodo(Aplicativo $aplicativo, Plataforma $plataforma): View
    {
        if ($aplicativo->status !== Aplicativo::STATUS_ATIVO) {
            abort(404);
        }

        if (! $aplicativo->plataformas()->whereKey($plataforma->id)->exists()) {
            abort(404);
        }

        $aplicativo->load([
            'categorias',
            'imagens',
            'linksDownload' => fn ($q) => $q->ativo()
                ->where('plataforma_id', $plataforma->id)
                ->orderBy('ordem')
                ->orderBy('id'),
        ]);

        $valores = $aplicativo->linksDownload->pluck('metodo')->unique()->values();
        $metodos = MetodoDownload::whereIn('valor', $valores)->get()->keyBy('valor');

        return view('catalogo.stepper-metodo', compact('aplicativo', 'plataforma', 'metodos'));
    }
}
