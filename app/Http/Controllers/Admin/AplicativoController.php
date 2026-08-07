<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AplicativoRequest;
use App\Models\Aplicativo;
use App\Models\Categoria;
use App\Models\Plataforma;
use App\Services\ExclusaoService;
use App\Services\ExportacaoCsvService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Gestão administrativa de aplicativos do catálogo (FSD seções 12 e 13).
 */
class AplicativoController extends Controller
{
    public function __construct(private ExclusaoService $exclusao)
    {
    }

    /**
     * Lista administrativa com filtros de status, categoria e busca.
     */
    public function index(Request $request): View
    {
        $filtros = $request->only(['status', 'categoria', 'busca']);

        $aplicativos = Aplicativo::query()
            ->with(['categorias', 'plataformas'])
            ->filtros($filtros)
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        $categorias = Categoria::orderBy('nome')->get();

        return view('admin.aplicativos.index', compact('aplicativos', 'categorias', 'filtros'));
    }

    /**
     * Exporta os aplicativos em CSV com os filtros atuais da listagem.
     * O formato segue o CSV de importação, permitindo a reimportação.
     */
    public function exportar(Request $request, ExportacaoCsvService $exportacao): StreamedResponse
    {
        return $exportacao->aplicativos($request->only(['status', 'categoria', 'busca']));
    }

    /**
     * Exibe o formulário de cadastro.
     */
    public function create(): View
    {
        $aplicativo = new Aplicativo(['status' => Aplicativo::STATUS_ATIVO]);
        $categorias = Categoria::orderBy('nome')->get();
        $plataformas = Plataforma::orderBy('nome')->get();

        return view('admin.aplicativos.form', compact('aplicativo', 'categorias', 'plataformas'));
    }

    /**
     * Cadastra um novo aplicativo.
     */
    public function store(AplicativoRequest $request): RedirectResponse
    {
        $aplicativo = Aplicativo::create($this->dados($request));
        $aplicativo->categorias()->sync($request->input('categorias', []));
        $aplicativo->plataformas()->sync($request->input('plataformas', []));

        return $this->redirecionarAposSalvar($aplicativo, $request->input('acao'))
            ->with('sucesso', 'Aplicativo cadastrado com sucesso.');
    }

    /**
     * Exibe o formulário de edição.
     */
    public function edit(Aplicativo $aplicativo): View
    {
        $aplicativo->load(['categorias', 'plataformas']);
        $categorias = Categoria::orderBy('nome')->get();
        $plataformas = Plataforma::orderBy('nome')->get();

        return view('admin.aplicativos.form', compact('aplicativo', 'categorias', 'plataformas'));
    }

    /**
     * Atualiza os dados do aplicativo.
     */
    public function update(AplicativoRequest $request, Aplicativo $aplicativo): RedirectResponse
    {
        $aplicativo->update($this->dados($request));
        $aplicativo->categorias()->sync($request->input('categorias', []));
        $aplicativo->plataformas()->sync($request->input('plataformas', []));

        return $this->redirecionarAposSalvar($aplicativo, $request->input('acao'))
            ->with('sucesso', 'Aplicativo atualizado com sucesso.');
    }

    /**
     * Ativa ou desativa um aplicativo.
     */
    public function status(Request $request, Aplicativo $aplicativo): RedirectResponse
    {
        $status = $request->input('status');

        if (! in_array($status, [Aplicativo::STATUS_ATIVO, Aplicativo::STATUS_INATIVO], true)) {
            return back()->with('erro', 'Status inválido.');
        }

        $aplicativo->update(['status' => $status]);

        $rotulo = $status === Aplicativo::STATUS_ATIVO ? 'Ativo' : 'Inativo';

        return back()->with('sucesso', "Status do aplicativo alterado para {$rotulo}.");
    }

    /**
     * Exclui (soft delete) um aplicativo.
     */
    public function destroy(Aplicativo $aplicativo): RedirectResponse
    {
        $this->exclusao->excluir($aplicativo);

        return redirect()->route('admin.aplicativos.index')
            ->with('sucesso', 'Aplicativo excluído.');
    }

    /**
     * Redireciona após salvar conforme a ação escolhida no formulário
     * (salvar, salvar e gerenciar imagens, salvar e gerenciar links).
     */
    private function redirecionarAposSalvar(Aplicativo $aplicativo, ?string $acao): RedirectResponse
    {
        return match ($acao) {
            'imagens' => redirect()->route('admin.aplicativos.imagens', $aplicativo),
            'links' => redirect()->route('admin.aplicativos.links', $aplicativo),
            default => redirect()->route('admin.aplicativos.index'),
        };
    }

    /**
     * Extrai apenas os campos de dados do aplicativo (sem vínculos).
     *
     * @return array<string, mixed>
     */
    private function dados(AplicativoRequest $request): array
    {
        return $request->only([
            'nome',
            'descricao',
            'versao',
            'data_atualizacao',
            'status',
            'link_youtube',
            'link_google_drive',
        ]);
    }
}
