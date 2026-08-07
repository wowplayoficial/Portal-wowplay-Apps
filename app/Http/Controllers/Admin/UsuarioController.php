<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RedefinirSenhaUsuarioRequest;
use App\Http\Requests\UsuarioRequest;
use App\Models\Usuario;
use App\Services\ExclusaoService;
use App\Services\ExportacaoCsvService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Gestão administrativa de usuários (FSD seções 12 e 14).
 */
class UsuarioController extends Controller
{
    public function __construct(private ExclusaoService $exclusao)
    {
    }

    /**
     * Lista usuários com filtros de status, perfil e busca.
     */
    public function index(Request $request): View
    {
        $filtros = $request->only(['status', 'perfil', 'busca']);

        $usuarios = Usuario::query()
            ->filtros($filtros)
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        return view('admin.usuarios.index', compact('usuarios', 'filtros'));
    }

    /**
     * Exporta os usuários em CSV com os filtros atuais da listagem.
     * A exportação nunca inclui senha ou hash.
     */
    public function exportar(Request $request, ExportacaoCsvService $exportacao): StreamedResponse
    {
        return $exportacao->usuarios($request->only(['status', 'perfil', 'busca']));
    }

    /**
     * Exibe o formulário de cadastro.
     */
    public function create(): View
    {
        $usuario = new Usuario([
            'perfil' => Usuario::PERFIL_USUARIO,
            'status' => Usuario::STATUS_ATIVO,
        ]);

        return view('admin.usuarios.form', compact('usuario'));
    }

    /**
     * Cadastra um novo usuário. A senha é definida pelo administrador e a
     * troca passa a ser obrigatória no primeiro acesso.
     */
    public function store(UsuarioRequest $request): RedirectResponse
    {
        $dados = $request->only(['nome', 'email', 'perfil', 'status']);

        $usuario = Usuario::create($dados + [
            'senha_hash' => Hash::make($request->input('senha')),
            'deve_trocar_senha' => true,
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('sucesso', 'Usuário cadastrado com sucesso.');
    }

    /**
     * Exibe o formulário de edição.
     */
    public function edit(Usuario $usuario): View
    {
        return view('admin.usuarios.form', compact('usuario'));
    }

    /**
     * Atualiza os dados básicos do usuário.
     */
    public function update(UsuarioRequest $request, Usuario $usuario): RedirectResponse
    {
        $dados = $request->only(['nome', 'email', 'perfil', 'status']);

        if ($usuario->id === $request->user()->id) {
            if ($dados['perfil'] !== Usuario::PERFIL_ADMINISTRADOR) {
                return back()->with('erro', 'Você não pode alterar o próprio perfil de administrador.');
            }

            if ($dados['status'] !== Usuario::STATUS_ATIVO) {
                return back()->with('erro', 'Você não pode desativar o próprio usuário.');
            }
        }

        $usuario->update($dados);

        return redirect()->route('admin.usuarios.index')
            ->with('sucesso', 'Usuário atualizado com sucesso.');
    }

    /**
     * Ativa ou desativa um usuário.
     */
    public function status(Request $request, Usuario $usuario): RedirectResponse
    {
        $status = $request->input('status');

        if (! in_array($status, [Usuario::STATUS_ATIVO, Usuario::STATUS_INATIVO], true)) {
            return back()->with('erro', 'Status inválido.');
        }

        if ($usuario->id === $request->user()->id && $status === Usuario::STATUS_INATIVO) {
            return back()->with('erro', 'Você não pode desativar o próprio usuário.');
        }

        $usuario->update(['status' => $status]);

        $rotulo = $status === Usuario::STATUS_ATIVO ? 'Ativo' : 'Inativo';

        return back()->with('sucesso', "Status do usuário alterado para {$rotulo}.");
    }

    /**
     * Exclui (soft delete) um usuário.
     */
    public function destroy(Request $request, Usuario $usuario): RedirectResponse
    {
        if ($usuario->id === $request->user()->id) {
            return back()->with('erro', 'Você não pode excluir o próprio usuário.');
        }

        $this->exclusao->excluir($usuario);

        return redirect()->route('admin.usuarios.index')
            ->with('sucesso', 'Usuário excluído.');
    }

    /**
     * Exibe o formulário de redefinição de senha.
     */
    public function formRedefinirSenha(Usuario $usuario): View
    {
        return view('admin.usuarios.redefinir-senha', compact('usuario'));
    }

    /**
     * Redefine a senha de um usuário. A nova senha é definida pelo
     * administrador e exige troca obrigatória no próximo acesso; o contador
     * de tentativas e o bloqueio temporário são zerados.
     */
    public function redefinirSenha(RedefinirSenhaUsuarioRequest $request, Usuario $usuario): RedirectResponse
    {
        $usuario->update([
            'senha_hash' => Hash::make($request->input('senha')),
            'deve_trocar_senha' => true,
            'tentativas_login' => 0,
            'bloqueado_ate' => null,
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('sucesso', 'Senha redefinida. O usuário deverá trocá-la no próximo acesso.');
    }
}
