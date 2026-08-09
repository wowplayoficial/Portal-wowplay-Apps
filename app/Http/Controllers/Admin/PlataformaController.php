<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlataformaIconeRequest;
use App\Models\Plataforma;
use App\Services\PlataformaIconeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gestão das plataformas fixas do catálogo (FSD seção 11).
 *
 * As plataformas são semeadas na instalação e não podem ser criadas ou
 * excluídas pela interface; o administrador gerencia apenas o ícone.
 */
class PlataformaController extends Controller
{
    public function __construct(private readonly PlataformaIconeService $icones)
    {
    }

    /**
     * Lista as plataformas com o ícone atual e o número de aplicativos.
     */
    public function index(): View
    {
        $plataformas = Plataforma::query()
            ->withCount('aplicativos')
            ->orderBy('nome')
            ->get();

        return view('admin.plataformas.index', compact('plataformas'));
    }

    /**
     * Envia (ou substitui) o ícone de uma plataforma.
     */
    public function enviarIcone(PlataformaIconeRequest $request, Plataforma $plataforma): RedirectResponse
    {
        $this->icones->salvarIcone($plataforma, $request->file('icone'));

        return redirect()->back()->with('sucesso', 'Ícone da plataforma atualizado com sucesso.');
    }

    /**
     * Remove o ícone da plataforma.
     */
    public function removerIcone(Plataforma $plataforma): RedirectResponse
    {
        $this->icones->removerIcone($plataforma);

        return redirect()->back()->with('sucesso', 'Ícone da plataforma removido.');
    }

    /**
     * Exibe o ícone da plataforma servido pelo controller (usuários
     * autenticados; usado no passo de escolha da plataforma do catálogo).
     */
    public function exibirIcone(Plataforma $plataforma): Response
    {
        return $this->icones->exibirIcone($plataforma);
    }
}
