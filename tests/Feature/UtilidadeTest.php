<?php

namespace Tests\Feature;

use App\Models\Usuario;
use App\Models\Utilidade;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class UtilidadeTest extends TestCase
{
    use DatabaseTransactions;

    public function test_visitante_e_redirecionado_ao_acessar_utilidades(): void
    {
        $response = $this->get(route('utilidades.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_usuario_autenticado_acessa_catalogo_de_utilidades(): void
    {
        $usuario = Usuario::factory()->create([
            'deve_trocar_senha' => false,
        ]);

        Utilidade::create([
            'titulo' => 'Ibo Player',
            'url' => 'https://iboplayer.com/device/login',
            'tipo' => Utilidade::TIPO_APLICATIVO,
            'status' => Utilidade::STATUS_ATIVO,
        ]);

        $response = $this->actingAs($usuario)->get(route('utilidades.index'));

        $response->assertOk();
        $response->assertViewIs('utilidades.index');
        $response->assertSee('Utilidades');
        $response->assertSee('Ibo Player');
    }

    public function test_utilidade_inativa_nao_aparece_para_o_usuario(): void
    {
        $usuario = Usuario::factory()->create([
            'deve_trocar_senha' => false,
        ]);

        $inativo = Utilidade::create([
            'titulo' => 'Aplicativo Secreto Oculto',
            'url' => 'https://exemplo.com/app-secreto',
            'tipo' => Utilidade::TIPO_APLICATIVO,
            'status' => Utilidade::STATUS_INATIVO,
        ]);

        $response = $this->actingAs($usuario)->get(route('utilidades.index'));

        $response->assertOk();
        $response->assertDontSee('Aplicativo Secreto Oculto');
    }

    public function test_imagem_de_utilidade_inexistente_retorna_404(): void
    {
        $usuario = Usuario::factory()->create([
            'deve_trocar_senha' => false,
        ]);

        $utilidade = Utilidade::create([
            'titulo' => 'App Sem Foto',
            'url' => 'https://exemplo.com/sem-foto',
            'tipo' => Utilidade::TIPO_APLICATIVO,
            'status' => Utilidade::STATUS_ATIVO,
            'imagem_caminho' => null,
        ]);

        $response = $this->actingAs($usuario)->get(route('utilidades.imagem', $utilidade));
        $response->assertNotFound();
    }
}
