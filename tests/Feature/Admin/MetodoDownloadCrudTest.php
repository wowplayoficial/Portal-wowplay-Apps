<?php

namespace Tests\Feature\Admin;

use App\Models\MetodoDownload;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MetodoDownloadCrudTest extends TestCase
{
    use DatabaseTransactions;

    private function administrador(): Usuario
    {
        return Usuario::factory()->administrador()->create();
    }

    private function usuarioComum(): Usuario
    {
        return Usuario::factory()->create();
    }

    public function test_visitante_e_redirecionado_para_login(): void
    {
        $this->get(route('admin.metodos.index'))->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_acessa_gestao_de_metodos(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.metodos.index'))
            ->assertForbidden();
    }

    public function test_administrador_visualiza_metodos_cadastrados(): void
    {
        $metodo = MetodoDownload::factory()->create(['nome' => 'Metodo Personalizado Unico '.uniqid()]);

        $this->actingAs($this->administrador())
            ->get(route('admin.metodos.index'))
            ->assertOk()
            ->assertSee($metodo->nome);
    }

    public function test_administrador_cadastra_metodo_personalizado(): void
    {
        $this->actingAs($this->administrador())
            ->post(route('admin.metodos.store'), [
                'nome' => 'Download via MediaFire',
                'valor' => 'mediafire',
                'status' => MetodoDownload::STATUS_ATIVO,
                'ordem' => 5,
            ])
            ->assertRedirect(route('admin.metodos.index'))
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('metodos_download', [
            'nome' => 'Download via MediaFire',
            'valor' => 'mediafire',
        ]);
    }

    public function test_administrador_edita_metodo_personalizado(): void
    {
        $metodo = MetodoDownload::factory()->create(['nome' => 'Nome Antigo', 'valor' => 'antigo']);

        $this->actingAs($this->administrador())
            ->put(route('admin.metodos.update', $metodo), [
                'nome' => 'Nome Atualizado',
                'valor' => 'antigo',
                'status' => MetodoDownload::STATUS_ATIVO,
                'ordem' => 3,
            ])
            ->assertRedirect(route('admin.metodos.index'))
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('metodos_download', [
            'id' => $metodo->id,
            'nome' => 'Nome Atualizado',
        ]);
    }

    public function test_valor_do_metodo_deve_ser_unico(): void
    {
        $existente = MetodoDownload::factory()->create(['valor' => 'mediafire']);

        $this->actingAs($this->administrador())
            ->from(route('admin.metodos.index'))
            ->post(route('admin.metodos.store'), [
                'nome' => 'Outro nome',
                'valor' => 'mediafire',
                'status' => MetodoDownload::STATUS_ATIVO,
            ])
            ->assertSessionHasErrors('valor');

        $this->assertSame(1, MetodoDownload::where('valor', 'mediafire')->count());
    }

    public function test_administrador_desativa_metodo(): void
    {
        $metodo = MetodoDownload::factory()->create(['status' => MetodoDownload::STATUS_ATIVO]);

        $this->actingAs($this->administrador())
            ->patch(route('admin.metodos.status', $metodo), ['status' => MetodoDownload::STATUS_INATIVO])
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('metodos_download', [
            'id' => $metodo->id,
            'status' => MetodoDownload::STATUS_INATIVO,
        ]);
    }

    public function test_administrador_exclui_metodo_com_soft_delete(): void
    {
        $metodo = MetodoDownload::factory()->create();

        $this->actingAs($this->administrador())
            ->delete(route('admin.metodos.destroy', $metodo))
            ->assertRedirect(route('admin.metodos.index'))
            ->assertSessionHas('sucesso');

        $this->assertSoftDeleted('metodos_download', ['id' => $metodo->id]);
    }

    public function test_metodo_personalizado_valido_no_cadastro_de_link(): void
    {
        $metodo = MetodoDownload::factory()->create(['nome' => 'MediaFire', 'valor' => 'mediafire']);
        $plataforma = \App\Models\Plataforma::factory()->create();
        $app = \App\Models\Aplicativo::factory()->create();
        $app->plataformas()->attach($plataforma->id);

        $this->actingAs($this->administrador())
            ->post(route('admin.aplicativos.links.store', $app), [
                'plataforma_id' => $plataforma->id,
                'metodo' => 'mediafire',
                'url' => 'https://externo.example.com/arquivo',
                'status' => 'ativo',
            ])
            ->assertRedirect(route('admin.aplicativos.links', $app))
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('links_download', [
            'aplicativo_id' => $app->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => 'mediafire',
        ]);
    }

    public function test_rotulos_de_metodos_incluem_personalizados(): void
    {
        MetodoDownload::factory()->create(['nome' => 'Mega', 'valor' => 'mega']);

        MetodoDownload::updateOrCreate(
            ['valor' => \App\Models\LinkDownload::METODO_AFTV_NEWS],
            ['nome' => 'AFTV News Downloader', 'status' => MetodoDownload::STATUS_ATIVO, 'ordem' => 0]
        );

        $rotulos = \App\Models\LinkDownload::rotulosMetodos();

        $this->assertSame('Mega', $rotulos['mega'] ?? null);
        $this->assertSame('AFTV News Downloader', $rotulos['aftv_news'] ?? null);
    }

    public function test_administrador_acessa_tela_de_gestao_do_icone(): void
    {
        $metodo = MetodoDownload::factory()->create(['nome' => 'Metodo Com Icone Unico '.uniqid()]);

        $this->actingAs($this->administrador())
            ->get(route('admin.metodos.icone', $metodo))
            ->assertOk()
            ->assertSee('Ícone')
            ->assertSee($metodo->nome);
    }

    public function test_administrador_envia_icone_do_metodo(): void
    {
        Storage::fake('local');

        $metodo = MetodoDownload::factory()->create();
        $arquivo = UploadedFile::fake()->image('icone-metodo.png', 256, 256);

        $this->actingAs($this->administrador())
            ->post(route('admin.metodos.icone.enviar', $metodo), ['icone' => $arquivo], ['Referer' => route('admin.metodos.icone', $metodo)])
            ->assertRedirect(route('admin.metodos.icone', $metodo));

        $metodo->refresh();
        $this->assertNotNull($metodo->icone_caminho);
        Storage::disk('local')->assertExists($metodo->icone_caminho);
    }

    public function test_icone_do_metodo_e_exibido_pela_rota_autenticada(): void
    {
        Storage::fake('local');

        $metodo = MetodoDownload::factory()->create();
        $arquivo = UploadedFile::fake()->image('icone-metodo.png');

        $this->actingAs($this->administrador())
            ->post(route('admin.metodos.icone.enviar', $metodo), ['icone' => $arquivo], ['Referer' => route('admin.metodos.icone', $metodo)]);

        $metodo->refresh();

        $this->actingAs($this->usuarioComum())
            ->get(route('metodos.icone', $metodo))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_rota_do_icone_do_metodo_requer_autenticacao(): void
    {
        $metodo = MetodoDownload::factory()->create();

        $this->get(route('metodos.icone', $metodo))->assertRedirect(route('login'));
    }

    public function test_administrador_remove_icone_do_metodo(): void
    {
        Storage::fake('local');

        $metodo = MetodoDownload::factory()->create();
        $arquivo = UploadedFile::fake()->image('icone-metodo.png');

        $this->actingAs($this->administrador())
            ->post(route('admin.metodos.icone.enviar', $metodo), ['icone' => $arquivo], ['Referer' => route('admin.metodos.icone', $metodo)]);

        $metodo->refresh();
        $caminho = $metodo->icone_caminho;

        $this->actingAs($this->administrador())
            ->delete(route('admin.metodos.icone.remover', $metodo), [], ['Referer' => route('admin.metodos.icone', $metodo)])
            ->assertRedirect(route('admin.metodos.icone', $metodo));

        $metodo->refresh();
        $this->assertNull($metodo->icone_caminho);
        Storage::disk('local')->assertMissing($caminho);
    }

    public function test_upload_de_icone_do_metodo_rejeita_arquivo_nao_imagem(): void
    {
        Storage::fake('local');

        $metodo = MetodoDownload::factory()->create();

        $this->actingAs($this->administrador())
            ->post(route('admin.metodos.icone.enviar', $metodo), [
                'icone' => UploadedFile::fake()->create('icone.txt', 100),
            ])
            ->assertSessionHasErrors('icone');
    }

    public function test_usuario_comum_nao_pode_enviar_icone_do_metodo(): void
    {
        $metodo = MetodoDownload::factory()->create();

        $this->actingAs($this->usuarioComum())
            ->post(route('admin.metodos.icone.enviar', $metodo), [
                'icone' => UploadedFile::fake()->image('icone.png'),
            ])
            ->assertForbidden();
    }
}
