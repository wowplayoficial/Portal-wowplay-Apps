<?php

namespace Tests\Feature\Admin;

use App\Models\Aplicativo;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlataformaIconeTest extends TestCase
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

    public function test_visitante_e_redirecionado_para_login_ao_acessar_plataformas(): void
    {
        $this->get(route('admin.plataformas.index'))->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_acessa_plataformas(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.plataformas.index'))
            ->assertForbidden();
    }

    public function test_administrador_acessa_tela_de_plataformas(): void
    {
        $plataforma = Plataforma::factory()->create(['nome' => 'Android Unico '.uniqid()]);

        $this->actingAs($this->admin())
            ->get(route('admin.plataformas.index'))
            ->assertOk()
            ->assertSee('Plataformas')
            ->assertSee($plataforma->nome);
    }

    public function test_administrador_envia_icone_da_plataforma(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $plataforma = Plataforma::factory()->create();
        $arquivo = UploadedFile::fake()->image('icone-android.png', 256, 256);

        $this->actingAs($admin)
            ->post(route('admin.plataformas.icone.enviar', $plataforma), ['icone' => $arquivo], ['Referer' => route('admin.plataformas.index')])
            ->assertRedirect(route('admin.plataformas.index'));

        $plataforma->refresh();
        $this->assertNotNull($plataforma->icone_caminho);
        Storage::disk('local')->assertExists($plataforma->icone_caminho);
    }

    public function test_icone_da_plataforma_e_exibido_pela_rota_autenticada(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $plataforma = Plataforma::factory()->create();
        $arquivo = UploadedFile::fake()->image('icone-android.png');

        $this->actingAs($admin)
            ->post(route('admin.plataformas.icone.enviar', $plataforma), ['icone' => $arquivo], ['Referer' => route('admin.plataformas.index')]);

        $plataforma->refresh();

        $this->actingAs($this->usuarioComum())
            ->get(route('plataformas.icone', $plataforma))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_rota_do_icone_requer_autenticacao(): void
    {
        $plataforma = Plataforma::factory()->create();

        $this->get(route('plataformas.icone', $plataforma))->assertRedirect(route('login'));
    }

    public function test_administrador_remove_icone_da_plataforma(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $plataforma = Plataforma::factory()->create();
        $arquivo = UploadedFile::fake()->image('icone-android.png');

        $this->actingAs($admin)
            ->post(route('admin.plataformas.icone.enviar', $plataforma), ['icone' => $arquivo], ['Referer' => route('admin.plataformas.index')]);

        $plataforma->refresh();
        $caminho = $plataforma->icone_caminho;

        $this->actingAs($admin)
            ->delete(route('admin.plataformas.icone.remover', $plataforma), [], ['Referer' => route('admin.plataformas.index')])
            ->assertRedirect(route('admin.plataformas.index'));

        $plataforma->refresh();
        $this->assertNull($plataforma->icone_caminho);
        Storage::disk('local')->assertMissing($caminho);
    }

    public function test_upload_de_icone_rejeita_arquivo_nao_imagem(): void
    {
        Storage::fake('local');

        $plataforma = Plataforma::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.plataformas.icone.enviar', $plataforma), [
                'icone' => UploadedFile::fake()->create('icone.txt', 100),
            ])
            ->assertSessionHasErrors('icone');
    }

    public function test_usuario_comum_nao_pode_enviar_icone(): void
    {
        $plataforma = Plataforma::factory()->create();

        $this->actingAs($this->usuarioComum())
            ->post(route('admin.plataformas.icone.enviar', $plataforma), [
                'icone' => UploadedFile::fake()->image('icone.png'),
            ])
            ->assertForbidden();
    }

    public function test_detalhe_exibe_icone_da_plataforma_quando_cadastrado(): void
    {
        Storage::fake('local');

        $imagem = imagecreatetruecolor(200, 200);
        imagefill($imagem, 0, 0, imagecolorallocate($imagem, 0, 150, 0));
        ob_start();
        imagepng($imagem);
        $binario = (string) ob_get_clean();
        imagedestroy($imagem);

        Storage::disk('local')->put('plataformas/android.png', $binario);

        $plataforma = Plataforma::factory()->create([
            'nome' => 'Android Central',
            'icone_caminho' => 'plataformas/android.png',
        ]);

        $app = Aplicativo::factory()->create(['nome' => 'App Com Plataforma Unico '.uniqid()]);
        $app->plataformas()->attach($plataforma->id);
        LinkDownload::factory()->create([
            'aplicativo_id' => $app->id,
            'plataforma_id' => $plataforma->id,
        ]);

        $this->actingAs($this->usuarioComum())
            ->get(route('catalogo.detalhe', $app))
            ->assertOk()
            ->assertSee(route('plataformas.icone', $plataforma), false);
    }

    public function test_detalhe_exibe_placeholder_quando_plataforma_sem_icone(): void
    {
        $plataforma = Plataforma::factory()->create(['nome' => 'Android Central']);

        $app = Aplicativo::factory()->create(['nome' => 'App Sem Icone Unico '.uniqid()]);
        $app->plataformas()->attach($plataforma->id);
        LinkDownload::factory()->create([
            'aplicativo_id' => $app->id,
            'plataforma_id' => $plataforma->id,
        ]);

        $this->actingAs($this->usuarioComum())
            ->get(route('catalogo.detalhe', $app))
            ->assertOk()
            ->assertSee('plataforma-cartao-icone', false)
            ->assertSee($plataforma->nome);
    }
}
