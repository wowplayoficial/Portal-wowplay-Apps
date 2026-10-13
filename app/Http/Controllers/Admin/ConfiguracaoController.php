<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConfiguracoesRequest;
use App\Models\Configuracao;
use App\Services\ConfiguracoesService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Configurações globais do sistema (FSD seções 12 e 20): nome do sistema,
 * logo, tempo de sessão, e-mail de contato e limite de tentativas de login.
 * Apenas administradores alteram; os valores refletem imediatamente no
 * sistema (nome e logo via serviço, tempo de sessão no próximo request).
 */
class ConfiguracaoController extends Controller
{
    public function __construct(private ConfiguracoesService $configuracoes)
    {
    }

    /**
     * Tela de configurações globais com os valores atuais e indicadores de backup.
     */
    public function index(\App\Services\BackupService $backup): View
    {
        $valores = [
            Configuracao::CHAVE_NOME_SISTEMA => $this->configuracoes->get(Configuracao::CHAVE_NOME_SISTEMA),
            Configuracao::CHAVE_TEMPO_SESSAO => $this->configuracoes->get(Configuracao::CHAVE_TEMPO_SESSAO),
            Configuracao::CHAVE_EMAIL_CONTATO => $this->configuracoes->get(Configuracao::CHAVE_EMAIL_CONTATO),
            Configuracao::CHAVE_LIMITE_TENTATIVAS_LOGIN => $this->configuracoes->get(Configuracao::CHAVE_LIMITE_TENTATIVAS_LOGIN),
        ];

        $temLogoPersonalizada = $this->configuracoes->caminhoLogoStorage() !== null;
        $estatisticasBackup = $backup->obterEstatisticas();

        return view('admin.configuracoes.index', compact('valores', 'temLogoPersonalizada', 'estatisticasBackup'));
    }

    /**
     * Salva as configurações globais editáveis.
     */
    public function salvar(ConfiguracoesRequest $request): RedirectResponse
    {
        $dados = $request->validated();

        $this->configuracoes->definir(
            Configuracao::CHAVE_NOME_SISTEMA,
            trim($dados['nome_sistema'])
        );
        $this->configuracoes->definir(
            Configuracao::CHAVE_EMAIL_CONTATO,
            trim($dados['email_contato'] ?? '')
        );
        $this->configuracoes->definir(
            Configuracao::CHAVE_TEMPO_SESSAO,
            (string) $dados['tempo_sessao']
        );
        $this->configuracoes->definir(
            Configuracao::CHAVE_LIMITE_TENTATIVAS_LOGIN,
            (string) $dados['limite_tentativas_login']
        );

        return redirect()->route('admin.configuracoes.index')
            ->with('sucesso', 'Configurações salvas com sucesso.');
    }

    /**
     * Envia uma nova logo para o sistema (storage protegido).
     */
    public function enviarLogo(ConfiguracoesRequest $request): RedirectResponse
    {
        $this->configuracoes->definirLogo($request->file('logo'));

        return redirect()->route('admin.configuracoes.index')
            ->with('sucesso', 'Logo atualizada com sucesso.');
    }

    /**
     * Remove a logo personalizada e restaura a padrão da instalação.
     */
    public function removerLogo(): RedirectResponse
    {
        if ($this->configuracoes->caminhoLogoStorage() === null) {
            return redirect()->route('admin.configuracoes.index');
        }

        $this->configuracoes->removerLogo();

        return redirect()->route('admin.configuracoes.index')
            ->with('sucesso', 'Logo padrão restaurada.');
    }

    /**
     * Exibe a logo personalizada servida do storage protegido.
     * Acessível a todos os usuários autenticados (cabeçalho do sistema).
     */
    public function exibirLogo(): \Symfony\Component\HttpFoundation\Response
    {
        return $this->configuracoes->exibirLogo();
    }
}
