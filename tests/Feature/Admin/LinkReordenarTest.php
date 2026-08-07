<?php

namespace Tests\Feature\Admin;

use App\Models\Aplicativo;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LinkReordenarTest extends TestCase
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

    private function link(Aplicativo $aplicativo, Plataforma $plataforma, int $ordem): LinkDownload
    {
        return LinkDownload::factory()->create([
            'aplicativo_id' => $aplicativo->id,
            'plataforma_id' => $plataforma->id,
            'ordem' => $ordem,
        ]);
    }

    public function test_visitante_e_redirecionado_para_login_ao_reordenar(): void
    {
        $aplicativo = Aplicativo::factory()->create();

        $this->post(route('admin.aplicativos.links.reordenar', $aplicativo), ['ordem' => [1, 2]])
            ->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_reordena_links(): void
    {
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($this->usuarioComum())
            ->postJson(route('admin.aplicativos.links.reordenar', $aplicativo), ['ordem' => [1, 2]])
            ->assertForbidden();
    }

    public function test_administrador_reordena_links_do_aplicativo(): void
    {
        $plataforma = Plataforma::factory()->create();
        $aplicativo = Aplicativo::factory()->create();
        $primeiro = $this->link($aplicativo, $plataforma, 0);
        $segundo = $this->link($aplicativo, $plataforma, 1);
        $terceiro = $this->link($aplicativo, $plataforma, 2);

        $this->actingAs($this->admin())
            ->postJson(route('admin.aplicativos.links.reordenar', $aplicativo), [
                'ordem' => [$terceiro->id, $primeiro->id, $segundo->id],
            ])
            ->assertOk()
            ->assertJson(['sucesso' => true]);

        $this->assertSame(0, $terceiro->fresh()->ordem);
        $this->assertSame(1, $primeiro->fresh()->ordem);
        $this->assertSame(2, $segundo->fresh()->ordem);
    }

    public function test_reordenacao_ignora_link_de_outro_aplicativo(): void
    {
        $plataforma = Plataforma::factory()->create();
        $aplicativo = Aplicativo::factory()->create();
        $outro = Aplicativo::factory()->create();
        $link = $this->link($aplicativo, $plataforma, 0);
        $linkDeOutro = $this->link($outro, $plataforma, 0);

        $this->actingAs($this->admin())
            ->postJson(route('admin.aplicativos.links.reordenar', $aplicativo), [
                'ordem' => [$link->id, $linkDeOutro->id],
            ])
            ->assertStatus(422);

        $this->assertSame(0, $link->fresh()->ordem);
        $this->assertSame(0, $linkDeOutro->fresh()->ordem);
    }

    public function test_reordenacao_sem_ordem_retorna_erro(): void
    {
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($this->admin())
            ->postJson(route('admin.aplicativos.links.reordenar', $aplicativo), ['ordem' => []])
            ->assertStatus(422);
    }
}
