<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImagemAplicativoRequest;
use App\Models\Aplicativo;
use App\Models\ImagemAplicativo;
use App\Services\ExclusaoService;
use App\Services\ImagemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gestão de imagens dos aplicativos (ícone, capa e galeria) e exibição
 * dos arquivos servidos pelo storage protegido (FSD seções 12 e 21).
 */
class ImagemAplicativoController extends Controller
{
    public function __construct(
        private ImagemService $imagens,
        private ExclusaoService $exclusao
    ) {
    }

    /**
     * Tela de gestão de imagens de um aplicativo.
     */
    public function index(Aplicativo $aplicativo): View
    {
        $aplicativo->load('imagens');

        return view('admin.aplicativos.imagens', compact('aplicativo'));
    }

    /**
     * Envia e registra uma imagem do aplicativo.
     */
    public function store(ImagemAplicativoRequest $request, Aplicativo $aplicativo): RedirectResponse
    {
        $this->imagens->salvar(
            $aplicativo,
            $request->file('imagem'),
            $request->input('tipo'),
            $request->integer('ordem')
        );

        return redirect()->route('admin.aplicativos.imagens', $aplicativo)
            ->with('sucesso', 'Imagem enviada com sucesso.');
    }

    /**
     * Exclui (soft delete) o registro da imagem.
     */
    public function destroy(ImagemAplicativo $imagem): RedirectResponse
    {
        $aplicativoId = $imagem->aplicativo_id;
        $this->exclusao->excluir($imagem);

        return redirect()->route('admin.aplicativos.imagens', $aplicativoId)
            ->with('sucesso', 'Imagem removida.');
    }

    /**
     * Exibe a imagem servida pelo controller (usuários autenticados).
     */
    public function exibir(ImagemAplicativo $imagem): Response
    {
        return $this->imagens->exibir($imagem);
    }
}
