<?php

namespace Tests\Feature;

use App\Models\Usuario;
use App\Notifications\RedefinicaoSenha;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AutenticacaoTest extends TestCase
{
    use DatabaseTransactions;

    public function test_usuario_nao_autenticado_e_redirecionado_para_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }

    public function test_login_com_credenciais_validas_redireciona_para_home(): void
    {
        $usuario = Usuario::factory()->create([
            'senha_hash' => Hash::make('senha-teste'),
        ]);

        $this->post(route('login.entrar'), [
            'email' => $usuario->email,
            'senha' => 'senha-teste',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($usuario);

        $usuario->refresh();
        $this->assertNotNull($usuario->ultimo_login_em);
        $this->assertSame(0, $usuario->tentativas_login);
    }

    public function test_login_com_senha_invalida_mostra_erro_generico_e_incrementa_tentativas(): void
    {
        $usuario = Usuario::factory()->create([
            'senha_hash' => Hash::make('senha-teste'),
        ]);

        $resposta = $this->from(route('login'))
            ->post(route('login.entrar'), [
                'email' => $usuario->email,
                'senha' => 'senha-errada',
            ]);

        $resposta->assertRedirect(route('login'));
        $resposta->assertSessionHas('erro', 'Credenciais inválidas.');
        $this->assertGuest();

        $this->assertSame(1, $usuario->refresh()->tentativas_login);
    }

    public function test_login_de_conta_inativa_e_negado(): void
    {
        $usuario = Usuario::factory()->create([
            'senha_hash' => Hash::make('senha-teste'),
            'status' => 'inativo',
        ]);

        $resposta = $this->from(route('login'))
            ->post(route('login.entrar'), [
                'email' => $usuario->email,
                'senha' => 'senha-teste',
            ]);

        $resposta->assertSessionHas('erro', 'Conta inativa.');
        $this->assertGuest();
    }

    public function test_login_nao_revela_se_o_email_nao_existe(): void
    {
        $resposta = $this->from(route('login'))
            ->post(route('login.entrar'), [
                'email' => 'nao-existe@hub.local',
                'senha' => 'qualquer-senha',
            ]);

        $resposta->assertSessionHas('erro', 'Credenciais inválidas.');
        $this->assertGuest();
    }

    public function test_limite_de_tentativas_gera_bloqueio_temporario(): void
    {
        $usuario = Usuario::factory()->create([
            'senha_hash' => Hash::make('senha-teste'),
        ]);

        $limite = (int) config('config.configuracoes_padrao.limite_tentativas_login', 5);

        for ($i = 1; $i <= $limite; $i++) {
            $resposta = $this->from(route('login'))
                ->post(route('login.entrar'), [
                    'email' => $usuario->email,
                    'senha' => 'senha-errada',
                ]);
        }

        $resposta->assertSessionHas('erro', 'Acesso bloqueado temporariamente. Tente novamente mais tarde.');

        $usuario->refresh();
        $this->assertNotNull($usuario->bloqueado_ate);
        $this->assertTrue($usuario->bloqueado_ate->isFuture());

        // Mesmo com a senha correta, o acesso continua bloqueado.
        $this->from(route('login'))
            ->post(route('login.entrar'), [
                'email' => $usuario->email,
                'senha' => 'senha-teste',
            ])
            ->assertSessionHas('erro', 'Acesso bloqueado temporariamente. Tente novamente mais tarde.');

        $this->assertGuest();
    }

    public function test_login_com_senha_padrao_exige_troca_obrigatoria(): void
    {
        $usuario = Usuario::factory()->create([
            'senha_hash' => Hash::make('Admin@2026'),
            'deve_trocar_senha' => true,
        ]);

        $this->post(route('login.entrar'), [
            'email' => $usuario->email,
            'senha' => 'Admin@2026',
        ])->assertRedirect(route('senha.trocar'));

        $this->assertAuthenticatedAs($usuario);

        // As demais telas ficam bloqueadas até a troca.
        $this->get(route('home'))->assertRedirect(route('senha.trocar'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('senha.trocar'));
    }

    public function test_troca_obrigatoria_de_senha_concluida_com_sucesso(): void
    {
        $usuario = Usuario::factory()->create([
            'senha_hash' => Hash::make('Admin@2026'),
            'deve_trocar_senha' => true,
        ]);

        $this->actingAs($usuario)
            ->from(route('senha.trocar'))
            ->post(route('senha.trocar.salvar'), [
                'senha_atual' => 'Admin@2026',
                'nova_senha' => 'NovaSenha@2026',
                'nova_senha_confirmation' => 'NovaSenha@2026',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHas('sucesso', 'Senha alterada com sucesso.');

        $usuario->refresh();
        $this->assertFalse($usuario->deve_trocar_senha);
        $this->assertTrue(Hash::check('NovaSenha@2026', $usuario->senha_hash));

        // Após a troca, o acesso às demais telas é liberado.
        $this->get(route('home'))->assertOk();
    }

    public function test_troca_obrigatoria_rejeita_nova_senha_igual_a_atual(): void
    {
        $usuario = Usuario::factory()->create([
            'senha_hash' => Hash::make('Admin@2026'),
            'deve_trocar_senha' => true,
        ]);

        $this->actingAs($usuario)
            ->from(route('senha.trocar'))
            ->post(route('senha.trocar.salvar'), [
                'senha_atual' => 'Admin@2026',
                'nova_senha' => 'Admin@2026',
                'nova_senha_confirmation' => 'Admin@2026',
            ])
            ->assertSessionHasErrors(['nova_senha']);

        $this->assertTrue($usuario->refresh()->deve_trocar_senha);
    }

    public function test_troca_obrigatoria_rejeita_senha_atual_incorreta(): void
    {
        $usuario = Usuario::factory()->create([
            'senha_hash' => Hash::make('Admin@2026'),
            'deve_trocar_senha' => true,
        ]);

        $this->actingAs($usuario)
            ->from(route('senha.trocar'))
            ->post(route('senha.trocar.salvar'), [
                'senha_atual' => 'senha-errada',
                'nova_senha' => 'NovaSenha@2026',
                'nova_senha_confirmation' => 'NovaSenha@2026',
            ])
            ->assertSessionHasErrors(['senha_atual']);
    }

    public function test_logout_encerra_a_sessao(): void
    {
        $usuario = Usuario::factory()->create();

        $this->actingAs($usuario)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_usuario_sem_perfil_administrador_nao_acessa_area_admin(): void
    {
        $usuario = Usuario::factory()->create();

        $this->actingAs($usuario)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_administrador_acessa_area_admin(): void
    {
        $admin = Usuario::factory()->administrador()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Administração');
    }

    public function test_recuperacao_de_senha_envia_link_com_mensagem_generica(): void
    {
        Notification::fake();

        $usuario = Usuario::factory()->create();

        $this->from(route('senha.esqueci'))
            ->post(route('senha.esqueci.enviar'), ['email' => $usuario->email])
            ->assertSessionHas('sucesso');

        Notification::assertSentTo($usuario, RedefinicaoSenha::class);
    }

    public function test_recuperacao_de_senha_nao_revela_email_inexistente(): void
    {
        Notification::fake();

        $this->from(route('senha.esqueci'))
            ->post(route('senha.esqueci.enviar'), ['email' => 'nao-existe@hub.local'])
            ->assertSessionHas('sucesso');

        Notification::assertNothingSent();
    }

    public function test_redefinicao_de_senha_com_token_valido(): void
    {
        $usuario = Usuario::factory()->create([
            'deve_trocar_senha' => true,
        ]);

        $token = Password::broker()->createToken($usuario);

        $this->from(route('senha.redefinir', $token))
            ->post(route('senha.redefinir.salvar'), [
                'token' => $token,
                'email' => $usuario->email,
                'senha' => 'NovaSenha@2026',
                'senha_confirmation' => 'NovaSenha@2026',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('sucesso');

        $usuario->refresh();
        $this->assertFalse($usuario->deve_trocar_senha);
        $this->assertTrue(Hash::check('NovaSenha@2026', $usuario->senha_hash));
    }

    public function test_redefinicao_de_senha_com_token_invalido_falha(): void
    {
        $usuario = Usuario::factory()->create();

        $this->from(route('senha.redefinir', 'token-invalido'))
            ->post(route('senha.redefinir.salvar'), [
                'token' => 'token-invalido',
                'email' => $usuario->email,
                'senha' => 'NovaSenha@2026',
                'senha_confirmation' => 'NovaSenha@2026',
            ])
            ->assertSessionHasErrors(['email']);
    }
}
