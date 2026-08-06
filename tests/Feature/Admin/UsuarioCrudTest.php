<?php

namespace Tests\Feature\Admin;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuarioCrudTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): Usuario
    {
        return Usuario::factory()->administrador()->create();
    }

    private function usuarioComum(): Usuario
    {
        return Usuario::factory()->create();
    }

    private function emailUnico(): string
    {
        return 'usuario-'.uniqid().'@hub.local';
    }

    public function test_visitante_e_redirecionado_para_login_ao_acessar_lista(): void
    {
        $this->get(route('admin.usuarios.index'))->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_acessa_rotas_de_usuarios(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.usuarios.index'))
            ->assertForbidden();
    }

    public function test_administrador_acessa_lista_de_usuarios(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.usuarios.index'))
            ->assertOk()
            ->assertSee('Novo usuário');
    }

    public function test_filtro_de_busca_retorna_usuario_correspondente(): void
    {
        $this->actingAs($this->admin());

        $nome = 'Pessoa Unica Teste '.uniqid();
        Usuario::factory()->create(['nome' => $nome]);

        $this->get(route('admin.usuarios.index', ['busca' => 'Pessoa Unica Teste']))
            ->assertOk()
            ->assertSee($nome);
    }

    public function test_busca_sem_resultado_mostra_estado_vazio(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.usuarios.index', ['busca' => 'nao-existe-xyz-123']))
            ->assertOk()
            ->assertSee('Nenhum usuário encontrado');
    }

    public function test_administrador_cadastra_usuario_com_senha(): void
    {
        $admin = $this->admin();
        $email = $this->emailUnico();

        $resposta = $this->actingAs($admin)
            ->post(route('admin.usuarios.store'), [
                'nome' => 'Novo Usuário',
                'email' => $email,
                'perfil' => Usuario::PERFIL_USUARIO,
                'status' => Usuario::STATUS_ATIVO,
                'senha' => 'Senha@123',
                'senha_confirmation' => 'Senha@123',
            ]);

        $resposta->assertRedirect(route('admin.usuarios.index'));
        $resposta->assertSessionHas('sucesso');

        $usuario = Usuario::where('email', $email)->first();
        $this->assertNotNull($usuario);
        $this->assertTrue($usuario->deve_trocar_senha);
        $this->assertTrue(Hash::check('Senha@123', $usuario->senha_hash));
        $this->assertSame($admin->id, $usuario->created_by);
    }

    public function test_cadastro_rejeita_email_duplicado(): void
    {
        $admin = $this->admin();
        $existente = $this->usuarioComum();

        $this->actingAs($admin)
            ->from(route('admin.usuarios.create'))
            ->post(route('admin.usuarios.store'), [
                'nome' => 'Duplicado',
                'email' => $existente->email,
                'perfil' => Usuario::PERFIL_USUARIO,
                'status' => Usuario::STATUS_ATIVO,
                'senha' => 'Senha@123',
                'senha_confirmation' => 'Senha@123',
            ])
            ->assertSessionHasErrors(['email']);
    }

    public function test_cadastro_rejeita_senha_curta(): void
    {
        $this->actingAs($this->admin())
            ->from(route('admin.usuarios.create'))
            ->post(route('admin.usuarios.store'), [
                'nome' => 'Senha Curta',
                'email' => $this->emailUnico(),
                'perfil' => Usuario::PERFIL_USUARIO,
                'status' => Usuario::STATUS_ATIVO,
                'senha' => '1234567',
                'senha_confirmation' => '1234567',
            ])
            ->assertSessionHasErrors(['senha']);
    }

    public function test_administrador_edita_usuario(): void
    {
        $admin = $this->admin();
        $usuario = $this->usuarioComum();

        $this->actingAs($admin)
            ->from(route('admin.usuarios.edit', $usuario))
            ->put(route('admin.usuarios.update', $usuario), [
                'nome' => 'Nome Atualizado',
                'email' => $usuario->email,
                'perfil' => Usuario::PERFIL_ADMINISTRADOR,
                'status' => Usuario::STATUS_ATIVO,
            ])
            ->assertRedirect(route('admin.usuarios.index'));

        $usuario->refresh();
        $this->assertSame('Nome Atualizado', $usuario->nome);
        $this->assertSame(Usuario::PERFIL_ADMINISTRADOR, $usuario->perfil);
        $this->assertSame($admin->id, $usuario->updated_by);
    }

    public function test_edicao_rejeita_email_duplicado_de_outro_usuario(): void
    {
        $admin = $this->admin();
        $outro = $this->usuarioComum();
        $alvo = $this->usuarioComum();

        $this->actingAs($admin)
            ->from(route('admin.usuarios.edit', $alvo))
            ->put(route('admin.usuarios.update', $alvo), [
                'nome' => $alvo->nome,
                'email' => $outro->email,
                'perfil' => $alvo->perfil,
                'status' => $alvo->status,
            ])
            ->assertSessionHasErrors(['email']);
    }

    public function test_edicao_aceita_manter_o_proprio_email(): void
    {
        $admin = $this->admin();
        $usuario = $this->usuarioComum();

        $this->actingAs($admin)
            ->from(route('admin.usuarios.edit', $usuario))
            ->put(route('admin.usuarios.update', $usuario), [
                'nome' => 'Mantém E-mail',
                'email' => $usuario->email,
                'perfil' => $usuario->perfil,
                'status' => $usuario->status,
            ])
            ->assertRedirect(route('admin.usuarios.index'));
    }

    public function test_administrador_altera_status_do_usuario(): void
    {
        $admin = $this->admin();
        $usuario = $this->usuarioComum();

        $this->actingAs($admin)
            ->from(route('admin.usuarios.index'))
            ->patch(route('admin.usuarios.status', $usuario), ['status' => 'inativo'])
            ->assertSessionHas('sucesso');

        $this->assertSame('inativo', $usuario->refresh()->status);

        $this->patch(route('admin.usuarios.status', $usuario), ['status' => 'ativo'])
            ->assertSessionHas('sucesso');

        $this->assertSame('ativo', $usuario->refresh()->status);
    }

    public function test_administrador_nao_pode_desativar_o_proprio_usuario(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->from(route('admin.usuarios.index'))
            ->patch(route('admin.usuarios.status', $admin), ['status' => 'inativo'])
            ->assertSessionHas('erro');

        $this->assertSame('ativo', $admin->refresh()->status);
    }

    public function test_exclusao_de_usuario_aplica_soft_delete(): void
    {
        $admin = $this->admin();
        $usuario = $this->usuarioComum();

        $this->actingAs($admin)
            ->delete(route('admin.usuarios.destroy', $usuario))
            ->assertRedirect(route('admin.usuarios.index'))
            ->assertSessionHas('sucesso');

        $this->assertNull(Usuario::find($usuario->id));
        $this->assertNotNull(Usuario::withTrashed()->find($usuario->id));
    }

    public function test_administrador_nao_pode_excluir_o_proprio_usuario(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->from(route('admin.usuarios.index'))
            ->delete(route('admin.usuarios.destroy', $admin))
            ->assertSessionHas('erro');

        $this->assertNotNull(Usuario::find($admin->id));
    }

    public function test_administrador_acessa_formulario_de_redefinicao_de_senha(): void
    {
        $usuario = $this->usuarioComum();

        $this->actingAs($this->admin())
            ->get(route('admin.usuarios.redefinir-senha', $usuario))
            ->assertOk()
            ->assertSee('Redefinir senha');
    }

    public function test_redefinicao_de_senha_marca_troca_obrigatoria(): void
    {
        $admin = $this->admin();
        $usuario = $this->usuarioComum();

        $this->actingAs($admin)
            ->from(route('admin.usuarios.redefinir-senha', $usuario))
            ->patch(route('admin.usuarios.redefinir-senha.salvar', $usuario), [
                'senha' => 'NovaSenha@123',
                'senha_confirmation' => 'NovaSenha@123',
            ])
            ->assertRedirect(route('admin.usuarios.index'))
            ->assertSessionHas('sucesso');

        $usuario->refresh();
        $this->assertTrue($usuario->deve_trocar_senha);
        $this->assertTrue(Hash::check('NovaSenha@123', $usuario->senha_hash));
    }

    public function test_redefinicao_de_senha_rejeita_senha_curta(): void
    {
        $usuario = $this->usuarioComum();

        $this->actingAs($this->admin())
            ->from(route('admin.usuarios.redefinir-senha', $usuario))
            ->patch(route('admin.usuarios.redefinir-senha.salvar', $usuario), [
                'senha' => '1234567',
                'senha_confirmation' => '1234567',
            ])
            ->assertSessionHasErrors(['senha']);
    }
}
