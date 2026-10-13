<?php

namespace Tests\Feature\Admin;

use App\Models\Usuario;
use App\Models\VideoTutorial;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class VideoTutorialTest extends TestCase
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

    public function test_visitante_e_redirecionado_para_login(): void
    {
        $this->get(route('tutoriais.index'))->assertRedirect(route('login'));
        $this->get(route('admin.tutoriais.index'))->assertRedirect(route('login'));
    }

    public function test_usuario_comum_acessa_central_de_tutoriais_e_assiste_video_ativo(): void
    {
        $tutorialAtivo = VideoTutorial::factory()->create([
            'titulo' => 'Tutorial Ativo '.uniqid(),
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'status' => 'ativo',
        ]);

        $tutorialInativo = VideoTutorial::factory()->create([
            'titulo' => 'Tutorial Oculto Inativo '.uniqid(),
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'status' => 'inativo',
        ]);

        $usuario = $this->usuarioComum();

        $response = $this->actingAs($usuario)->get(route('tutoriais.index'));

        $response->assertOk()
            ->assertSee('Central de Vídeos Tutoriais')
            ->assertSee('Vídeos Tutoriais')
            ->assertSee($tutorialAtivo->titulo)
            ->assertDontSee($tutorialInativo->titulo)
            ->assertDontSee('Cadastrar Vídeo Tutorial')
            ->assertDontSee('Salvar Vídeo Tutorial');
    }

    public function test_usuario_comum_nao_executa_acoes_administrativas_de_tutoriais(): void
    {
        $tutorial = VideoTutorial::factory()->create(['status' => 'ativo']);

        $usuario = $this->usuarioComum();

        $this->actingAs($usuario)
            ->post(route('admin.tutoriais.store'), ['titulo' => 'Novo', 'url' => 'https://youtube.com/watch?v=abc'])
            ->assertForbidden();

        $this->actingAs($usuario)
            ->put(route('admin.tutoriais.update', $tutorial), ['titulo' => 'Alt', 'url' => 'https://youtube.com/watch?v=abc'])
            ->assertForbidden();

        $this->actingAs($usuario)
            ->patch(route('admin.tutoriais.status', $tutorial))
            ->assertForbidden();

        $this->actingAs($usuario)
            ->delete(route('admin.tutoriais.destroy', $tutorial))
            ->assertForbidden();
    }

    public function test_administrador_acessa_tela_com_player_central_youtube(): void
    {
        $tutorial = VideoTutorial::factory()->create([
            'titulo' => 'Tutorial YouTube '.uniqid(),
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.tutoriais.index', ['tutorial_id' => $tutorial->id]))
            ->assertOk()
            ->assertSee('Central de Vídeos Tutoriais')
            ->assertSee($tutorial->titulo)
            ->assertSee('player-central')
            ->assertSee('dQw4w9WgXcQ');
    }

    public function test_reproducao_de_link_google_drive(): void
    {
        $tutorial = VideoTutorial::factory()->create([
            'titulo' => 'Tutorial Google Drive '.uniqid(),
            'url' => 'https://drive.google.com/file/d/1a2b3c4d5e/view?usp=sharing',
        ]);

        $this->assertEquals('drive', $tutorial->tipoMidia());
        $this->assertEquals('https://drive.google.com/file/d/1a2b3c4d5e/preview', $tutorial->embedUrl());

        $this->actingAs($this->admin())
            ->get(route('admin.tutoriais.index', ['tutorial_id' => $tutorial->id]))
            ->assertOk()
            ->assertSee('Google Drive')
            ->assertSee('https://drive.google.com/file/d/1a2b3c4d5e/preview');
    }

    public function test_reproducao_de_link_vimeo(): void
    {
        $tutorial = VideoTutorial::factory()->create([
            'titulo' => 'Tutorial Vimeo '.uniqid(),
            'url' => 'https://vimeo.com/76979871',
        ]);

        $this->assertEquals('vimeo', $tutorial->tipoMidia());
        $this->assertEquals('https://player.vimeo.com/video/76979871', $tutorial->embedUrl());
    }

    public function test_reproducao_de_link_loom(): void
    {
        $tutorial = VideoTutorial::factory()->create([
            'titulo' => 'Tutorial Loom '.uniqid(),
            'url' => 'https://www.loom.com/share/abc123def456',
        ]);

        $this->assertEquals('loom', $tutorial->tipoMidia());
        $this->assertEquals('https://www.loom.com/embed/abc123def456', $tutorial->embedUrl());
    }

    public function test_reproducao_de_video_direto_mp4(): void
    {
        $tutorial = VideoTutorial::factory()->create([
            'titulo' => 'Tutorial MP4 Direto '.uniqid(),
            'url' => 'https://example.com/videos/tutorial.mp4',
        ]);

        $this->assertEquals('video_html5', $tutorial->tipoMidia());
        $this->assertTrue($tutorial->isHtml5Video());

        $this->actingAs($this->admin())
            ->get(route('admin.tutoriais.index', ['tutorial_id' => $tutorial->id]))
            ->assertOk()
            ->assertSee('Vídeo Direto (MP4)')
            ->assertSee('<video controls', false);
    }

    public function test_administrador_cadastra_novo_video_tutorial_com_dispositivo(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.tutoriais.store'), [
                'titulo' => 'Tutorial TV Box e Fire Stick',
                'url' => 'https://www.youtube.com/watch?v=TESTEMANUAL123',
                'plataforma_dispositivo' => 'TV Box',
                'descricao' => 'Tutorial para TV Box.',
                'status' => 'ativo',
            ])
            ->assertRedirect()
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('videos_tutoriais', [
            'titulo' => 'Tutorial TV Box e Fire Stick',
            'url' => 'https://www.youtube.com/watch?v=TESTEMANUAL123',
            'plataforma_dispositivo' => 'TV Box',
        ]);
    }

    public function test_administrador_atualiza_video_tutorial(): void
    {
        $tutorial = VideoTutorial::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('admin.tutoriais.update', $tutorial), [
                'titulo' => 'Título Atualizado',
                'url' => 'https://vimeo.com/12345678',
                'plataforma_dispositivo' => 'Mobile',
                'descricao' => 'Nova descrição',
                'status' => 'inativo',
            ])
            ->assertRedirect(route('admin.tutoriais.index', ['tutorial_id' => $tutorial->id]))
            ->assertSessionHas('sucesso');

        $tutorial->refresh();
        $this->assertEquals('Título Atualizado', $tutorial->titulo);
        $this->assertEquals('https://vimeo.com/12345678', $tutorial->url);
        $this->assertEquals('Mobile', $tutorial->plataforma_dispositivo);
        $this->assertEquals('inativo', $tutorial->status);
    }

    public function test_administrador_alterna_status(): void
    {
        $tutorial = VideoTutorial::factory()->create(['status' => 'ativo']);

        $this->actingAs($this->admin())
            ->patch(route('admin.tutoriais.status', $tutorial))
            ->assertRedirect()
            ->assertSessionHas('sucesso');

        $tutorial->refresh();
        $this->assertEquals('inativo', $tutorial->status);
    }

    public function test_administrador_exclui_video_tutorial(): void
    {
        $tutorial = VideoTutorial::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.tutoriais.destroy', $tutorial))
            ->assertRedirect(route('admin.tutoriais.index'))
            ->assertSessionHas('sucesso');

        $this->assertSoftDeleted('videos_tutoriais', ['id' => $tutorial->id]);
    }

    public function test_validacao_rejeita_campos_obrigatorios_e_url_invalida(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.tutoriais.store'), [
                'titulo' => '',
                'url' => 'url-invalida',
            ])
            ->assertSessionHasErrors(['titulo', 'url']);
    }
}
