<?php

namespace Tests\Feature;

use App\Models\Aplicativo;
use App\Models\RelatoProblema;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RelatoProblemaTest extends TestCase
{
    use DatabaseTransactions;

    private function usuario(): Usuario
    {
        return Usuario::factory()->create();
    }

    public function test_visitante_nao_autenticado_e_redirecionado_para_login(): void
    {
        $this->get(route('relatos.meus'))->assertRedirect(route('login'));
        $this->post(route('relatos.enviar', Aplicativo::factory()->create()))
            ->assertRedirect(route('login'));
    }

    public function test_usuario_enviar_problema_cria_relato_aberto_vinculado_a_ele(): void
    {
        $usuario = $this->usuario();
        $app = Aplicativo::factory()->create(['nome' => 'App Relato Unico '.uniqid()]);

        $this->actingAs($usuario)
            ->post(route('relatos.enviar', $app), [
                'descricao' => 'O aplicativo fecha sozinho ao abrir o player.',
            ])
            ->assertRedirect(route('relatos.meus'))
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('relatos_problemas', [
            'aplicativo_id' => $app->id,
            'usuario_id' => $usuario->id,
            'status' => RelatoProblema::STATUS_ABERTO,
            'descricao' => 'O aplicativo fecha sozinho ao abrir o player.',
        ]);
    }

    public function test_envio_rejeita_descricao_obrigatoria(): void
    {
        $app = Aplicativo::factory()->create();

        $this->actingAs($this->usuario())
            ->from(route('relatos.criar', $app))
            ->post(route('relatos.enviar', $app), ['descricao' => ''])
            ->assertSessionHasErrors(['descricao']);
    }

    public function test_envio_para_aplicativo_inativo_retorna_404(): void
    {
        $app = Aplicativo::factory()->inativo()->create();

        $this->actingAs($this->usuario())
            ->post(route('relatos.enviar', $app), ['descricao' => 'Problema ao instalar.'])
            ->assertNotFound();
    }

    public function test_usuario_acessa_formulario_de_envio_do_aplicativo(): void
    {
        $app = Aplicativo::factory()->create(['nome' => 'App Enviar Unico '.uniqid()]);

        $this->actingAs($this->usuario())
            ->get(route('relatos.criar', $app))
            ->assertOk()
            ->assertSee('Enviar problema')
            ->assertSee($app->nome);
    }

    public function test_home_do_catalogo_exibe_link_enviar_problema(): void
    {
        $app = Aplicativo::factory()->create(['nome' => 'App Detalhe Relato '.uniqid()]);

        $this->actingAs($this->usuario())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Relatar problema')
            ->assertSee(route('relatos.criar', $app), false);
    }

    public function test_usuario_visualiza_apenas_os_proprios_relatos(): void
    {
        $usuario = $this->usuario();
        $outroUsuario = $this->usuario();

        $proprio = RelatoProblema::factory()->create([
            'usuario_id' => $usuario->id,
            'descricao' => 'Meu problema exclusivo '.uniqid(),
        ]);

        RelatoProblema::factory()->create([
            'usuario_id' => $outroUsuario->id,
            'descricao' => 'Problema de outro usuario '.uniqid(),
        ]);

        $this->actingAs($usuario)
            ->get(route('relatos.meus'))
            ->assertOk()
            ->assertSee($proprio->descricao)
            ->assertDontSee('Problema de outro usuario');
    }

    public function test_meus_relatos_mostra_estado_vazio(): void
    {
        $this->actingAs($this->usuario())
            ->get(route('relatos.meus'))
            ->assertOk()
            ->assertSee('Nenhum relato encontrado');
    }

    public function test_usuario_complementa_proprio_relato_enquanto_aberto(): void
    {
        $usuario = $this->usuario();
        $relato = RelatoProblema::factory()->create([
            'usuario_id' => $usuario->id,
            'status' => RelatoProblema::STATUS_ABERTO,
            'descricao' => 'Descrição original.',
        ]);

        $this->actingAs($usuario)
            ->from(route('relatos.meus'))
            ->post(route('relatos.complementar', $relato), ['complemento' => 'Detalhe adicional sobre o erro.'])
            ->assertSessionHas('sucesso');

        $relato->refresh();
        $this->assertStringContainsString('Descrição original.', $relato->descricao);
        $this->assertStringContainsString('Detalhe adicional sobre o erro.', $relato->descricao);
    }

    public function test_usuario_nao_complementa_relato_de_outro_usuario(): void
    {
        $dono = $this->usuario();
        $outro = $this->usuario();
        $relato = RelatoProblema::factory()->create([
            'usuario_id' => $dono->id,
            'status' => RelatoProblema::STATUS_ABERTO,
            'descricao' => 'Descrição do dono.',
        ]);

        $this->actingAs($outro)
            ->from(route('relatos.meus'))
            ->post(route('relatos.complementar', $relato), ['complemento' => 'Tentativa indevida.'])
            ->assertSessionHas('erro');

        $this->assertSame('Descrição do dono.', $relato->refresh()->descricao);
    }

    public function test_usuario_nao_complementa_relato_fora_do_status_aberto(): void
    {
        $usuario = $this->usuario();
        $relato = RelatoProblema::factory()->emAnalise()->create([
            'usuario_id' => $usuario->id,
            'descricao' => 'Descrição em análise.',
        ]);

        $this->actingAs($usuario)
            ->from(route('relatos.meus'))
            ->post(route('relatos.complementar', $relato), ['complemento' => 'Complemento tardio.'])
            ->assertSessionHas('erro');

        $this->assertSame('Descrição em análise.', $relato->refresh()->descricao);
    }

    public function test_complemento_rejeita_texto_vazio(): void
    {
        $usuario = $this->usuario();
        $relato = RelatoProblema::factory()->create([
            'usuario_id' => $usuario->id,
            'status' => RelatoProblema::STATUS_ABERTO,
        ]);

        $this->actingAs($usuario)
            ->from(route('relatos.meus'))
            ->post(route('relatos.complementar', $relato), ['complemento' => ''])
            ->assertSessionHasErrors(['complemento']);
    }
}
