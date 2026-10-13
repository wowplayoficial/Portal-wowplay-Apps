<?php

namespace Tests\Feature\Admin;

use App\Models\Usuario;
use App\Models\Utilidade;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UtilidadeCrudTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_usuario_comum_nao_acessa_admin_utilidades(): void
    {
        $comum = Usuario::factory()->create([
            'perfil' => Usuario::PERFIL_USUARIO,
            'deve_trocar_senha' => false,
        ]);

        $response = $this->actingAs($comum)->get(route('admin.utilidades.index'));
        $response->assertForbidden();
    }

    public function test_administrador_acessa_listagem_de_utilidades(): void
    {
        $admin = Usuario::factory()->create([
            'perfil' => Usuario::PERFIL_ADMINISTRADOR,
            'deve_trocar_senha' => false,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.utilidades.index'));
        $response->assertOk();
        $response->assertViewIs('admin.utilidades.index');
        $response->assertSee('Gerenciamento de Utilidades');
    }

    public function test_administrador_cadastra_nova_utilidade(): void
    {
        $admin = Usuario::factory()->create([
            'perfil' => Usuario::PERFIL_ADMINISTRADOR,
            'deve_trocar_senha' => false,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.utilidades.store'), [
            'titulo' => 'Novo Player 8K',
            'tipo' => 'aplicativo',
            'url' => 'https://player8k.com/login',
            'status' => 'ativo',
            'ordem' => 10,
            'descricao' => 'Player web para testes',
        ]);

        $response->assertRedirect(route('admin.utilidades.index'));
        $response->assertSessionHas('sucesso');

        $this->assertDatabaseHas('utilidades', [
            'titulo' => 'Novo Player 8K',
            'url' => 'https://player8k.com/login',
            'tipo' => 'aplicativo',
            'status' => 'ativo',
        ]);
    }

    public function test_administrador_atualiza_utilidade(): void
    {
        $admin = Usuario::factory()->create([
            'perfil' => Usuario::PERFIL_ADMINISTRADOR,
            'deve_trocar_senha' => false,
        ]);

        $utilidade = Utilidade::create([
            'titulo' => 'Painel Antigo',
            'tipo' => 'painel',
            'url' => 'https://painelantigo.com',
            'status' => 'ativo',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.utilidades.update', $utilidade), [
            'titulo' => 'Painel Atualizado',
            'tipo' => 'painel',
            'url' => 'https://painelatualizado.com/v2',
            'status' => 'ativo',
            'ordem' => 5,
        ]);

        $response->assertRedirect(route('admin.utilidades.index'));
        $this->assertDatabaseHas('utilidades', [
            'id' => $utilidade->id,
            'titulo' => 'Painel Atualizado',
            'url' => 'https://painelatualizado.com/v2',
        ]);
    }

    public function test_administrador_alterna_status_da_utilidade(): void
    {
        $admin = Usuario::factory()->create([
            'perfil' => Usuario::PERFIL_ADMINISTRADOR,
            'deve_trocar_senha' => false,
        ]);

        $utilidade = Utilidade::create([
            'titulo' => 'App para Pausar',
            'tipo' => 'aplicativo',
            'url' => 'https://exemplo.com/app',
            'status' => 'ativo',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.utilidades.status', $utilidade));
        $response->assertRedirect();

        $this->assertEquals('inativo', $utilidade->fresh()->status);
    }

    public function test_administrador_exclui_utilidade_com_soft_delete(): void
    {
        $admin = Usuario::factory()->create([
            'perfil' => Usuario::PERFIL_ADMINISTRADOR,
            'deve_trocar_senha' => false,
        ]);

        $utilidade = Utilidade::create([
            'titulo' => 'App Para Deletar',
            'tipo' => 'aplicativo',
            'url' => 'https://exemplo.com/deletar',
            'status' => 'ativo',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.utilidades.destroy', $utilidade));
        $response->assertRedirect(route('admin.utilidades.index'));

        $this->assertSoftDeleted('utilidades', ['id' => $utilidade->id]);
    }

    public function test_validacao_rejeita_dados_invalidos(): void
    {
        $admin = Usuario::factory()->create([
            'perfil' => Usuario::PERFIL_ADMINISTRADOR,
            'deve_trocar_senha' => false,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.utilidades.store'), [
            'titulo' => '',
            'tipo' => 'tipo_invalido',
            'url' => 'nao-e-uma-url',
            'status' => 'invalido',
        ]);

        $response->assertSessionHasErrors(['titulo', 'tipo', 'url', 'status']);
    }
}
