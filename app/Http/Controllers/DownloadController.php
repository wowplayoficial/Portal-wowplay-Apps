<?php

namespace App\Http\Controllers;

use App\Http\Requests\DownloadRequest;
use App\Models\Aplicativo;
use App\Models\Download;
use App\Models\LinkDownload;
use App\Services\LogErroService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

/**
 * Fluxo de download (FSD seções 12, 13 e 14): o download é registrado na
 * tabela `downloads` (usuário, aplicativo, plataforma, método e data/hora)
 * ANTES do redirecionamento para o link externo. Uma falha no registro
 * impede o redirecionamento e exibe mensagem segura ao usuário.
 */
class DownloadController extends Controller
{
    public function __construct(private LogErroService $logErro)
    {
    }

    /**
     * Registra o download e redireciona para a URL externa do link escolhido.
     *
     * Regras de negócio aplicadas aqui (não apenas no formulário):
     * - apenas aplicativos ativos podem ser baixados;
     * - o link deve pertencer ao aplicativo, estar ativo e corresponder à
     *   plataforma escolhida.
     */
    public function baixar(DownloadRequest $request, Aplicativo $aplicativo): RedirectResponse
    {
        if ($aplicativo->status !== Aplicativo::STATUS_ATIVO) {
            abort(404);
        }

        $link = $aplicativo->linksDownload()
            ->ativo()
            ->where('id', $request->integer('link_id'))
            ->where('plataforma_id', $request->integer('plataforma_id'))
            ->first();

        if (! $link) {
            return back()->with('erro', 'Link indisponível.');
        }

        return $this->registrarERedirecionar($request, $aplicativo, $link);
    }

    /**
     * Download direto (atalho da home do catálogo): registra o download
     * usando o link ativo com método "direto" cadastrado pelo administrador
     * e redireciona para o link externo, sem etapas de escolha.
     */
    public function baixarDireto(Request $request, Aplicativo $aplicativo): RedirectResponse
    {
        if ($aplicativo->status !== Aplicativo::STATUS_ATIVO) {
            abort(404);
        }

        $link = $aplicativo->linksDownload()
            ->ativo()
            ->where('metodo', LinkDownload::METODO_DIRETO)
            ->orderBy('ordem')
            ->orderBy('id')
            ->first();

        if (! $link) {
            return back()->with('erro', 'Nenhum método de download disponível para este aplicativo.');
        }

        return $this->registrarERedirecionar($request, $aplicativo, $link);
    }

    /**
     * Registra o download na tabela `downloads` antes do redirecionamento
     * externo. Uma falha de registro impede o redirecionamento e exibe
     * mensagem segura (detalhe técnico apenas no log).
     */
    private function registrarERedirecionar(Request $request, Aplicativo $aplicativo, LinkDownload $link): RedirectResponse
    {
        try {
            Download::create([
                'usuario_id' => $request->user()->id,
                'aplicativo_id' => $aplicativo->id,
                'plataforma_id' => $link->plataforma_id,
                'metodo' => $link->metodo,
                'realizado_em' => now(),
            ]);
        } catch (Throwable $erro) {
            $this->logErro->registrarExcecao($erro);

            return back()->with('erro', 'Não foi possível registrar o download. Tente novamente.');
        }

        return redirect()->away($link->url);
    }
}
