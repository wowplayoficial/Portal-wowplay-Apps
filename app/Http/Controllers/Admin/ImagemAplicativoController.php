<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImagemAplicativoRequest;
use App\Models\Aplicativo;
use App\Models\ImagemAplicativo;
use App\Services\ImagemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gestão do ícone dos aplicativos e exibição dos arquivos servidos pelo
 * storage protegido (FSD seções 12 e 21).
 */
class ImagemAplicativoController extends Controller
{
    public function __construct(
        private ImagemService $imagens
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
     * Envia e registra o ícone do aplicativo.
     */
    public function store(ImagemAplicativoRequest $request, Aplicativo $aplicativo): RedirectResponse
    {
        $this->imagens->salvar(
            $aplicativo,
            $request->file('imagem'),
            ImagemAplicativo::TIPO_ICONE,
            $request->integer('ordem')
        );

        return redirect()->route('admin.aplicativos.imagens', $aplicativo)
            ->with('sucesso', 'Ícone enviado com sucesso.');
    }

    /**
     * Exclui definitivamente o ícone (hard delete: registro e arquivo do
     * storage). Ícones fora de uso não são mantidos no sistema.
     */
    public function destroy(ImagemAplicativo $imagem): RedirectResponse
    {
        $aplicativoId = $imagem->aplicativo_id;
        $this->imagens->excluir($imagem);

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
