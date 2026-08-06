<?php

namespace Tests\Feature;

use App\Models\Aplicativo;
use App\Models\Download;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DownloadTest extends TestCase
{
    use DatabaseTransactions;

    private function usuario(): Usuario
    {
        return Usuario::factory()->create();
    }

    private function linkAtivo(Aplicativo $aplicativo, Plataforma $plataforma, string $metodo = LinkDownload::METODO_DIRETO, string $url = 'https://externo.example.com/app'): LinkDownload
    {
        return LinkDownload::factory()->create([
            'aplicativo_id' => $aplicativo->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => $metodo,
            'url' => $url,
            'status' => LinkDownload::STATUS_ATIVO,
        ]);
    }

    public function test_visitante_nao_autenticado_e_redirecionado_para_login(): void
    {
        $app = Aplicativo::factory()->create();
        $antes = Download::count();

        $this->post(route('catalogo.baixar', $app), [
            'plataforma_id' => 1,
            'link_id' => 1,
        ])->assertRedirect(route('login'));

        $this->assertSame($antes, Download::count());
    }

    public function test_usuario_baixa_registra_historico_e_redireciona_para_link_externo(): void
    {
        $usuario = $this->usuario();
        $plataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create(['nome' => 'App Baixar Unico '.uniqid()]);
        $app->plataformas()->attach($plataforma->id);

        $link = $this->linkAtivo($app, $plataforma, LinkDownload::METODO_NTDOWN, 'https://download.externo.example.com/nv');

        $this->actingAs($usuario)
            ->post(route('catalogo.baixar', $app), [
                'plataforma_id' => $plataforma->id,
                'link_id' => $link->id,
            ])
            ->assertRedirect('https://download.externo.example.com/nv');

        $this->assertDatabaseHas('downloads', [
            'usuario_id' => $usuario->id,
            'aplicativo_id' => $app->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => LinkDownload::METODO_NTDOWN,
        ]);
    }

    public function test_download_de_aplicativo_inativo_retorna_404(): void
    {
        $usuario = $this->usuario();
        $plataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->inativo()->create();
        $link = $this->linkAtivo($app, $plataforma);
        $antes = Download::count();

        $this->actingAs($usuario)
            ->post(route('catalogo.baixar', $app), [
                'plataforma_id' => $plataforma->id,
                'link_id' => $link->id,
            ])
            ->assertNotFound();

        $this->assertSame($antes, Download::count());
    }

    public function test_download_com_link_inativo_nao_registra_e_mostra_link_indisponivel(): void
    {
        $usuario = $this->usuario();
        $plataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create();
        $antes = Download::count();

        $link = LinkDownload::factory()->create([
            'aplicativo_id' => $app->id,
            'plataforma_id' => $plataforma->id,
            'status' => LinkDownload::STATUS_INATIVO,
        ]);

        $this->actingAs($usuario)
            ->post(route('catalogo.baixar', $app), [
                'plataforma_id' => $plataforma->id,
                'link_id' => $link->id,
            ])
            ->assertSessionHas('erro', 'Link indisponível.');

        $this->assertSame($antes, Download::count());
    }

    public function test_download_com_link_de_outro_aplicativo_nao_registra(): void
    {
        $usuario = $this->usuario();
        $plataforma = Plataforma::factory()->create();
        $appAlvo = Aplicativo::factory()->create();
        $outroApp = Aplicativo::factory()->create();
        $antes = Download::count();

        $linkDoOutroApp = $this->linkAtivo($outroApp, $plataforma);

        $this->actingAs($usuario)
            ->post(route('catalogo.baixar', $appAlvo), [
                'plataforma_id' => $plataforma->id,
                'link_id' => $linkDoOutroApp->id,
            ])
            ->assertSessionHas('erro', 'Link indisponível.');

        $this->assertSame($antes, Download::count());
    }

    public function test_download_com_plataforma_divergente_do_link_nao_registra(): void
    {
        $usuario = $this->usuario();
        $plataformaDoLink = Plataforma::factory()->create();
        $outraPlataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create();
        $app->plataformas()->attach([$plataformaDoLink->id, $outraPlataforma->id]);
        $antes = Download::count();

        $link = $this->linkAtivo($app, $plataformaDoLink);

        $this->actingAs($usuario)
            ->post(route('catalogo.baixar', $app), [
                'plataforma_id' => $outraPlataforma->id,
                'link_id' => $link->id,
            ])
            ->assertSessionHas('erro', 'Link indisponível.');

        $this->assertSame($antes, Download::count());
    }

    public function test_falha_no_registro_impede_redirecionamento_com_mensagem_segura(): void
    {
        $usuario = $this->usuario();
        $plataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create();
        $antes = Download::count();

        $link = $this->linkAtivo($app, $plataforma);

        Download::creating(function () {
            throw new \RuntimeException('falha simulada na persistência');
        });

        $this->actingAs($usuario)
            ->post(route('catalogo.baixar', $app), [
                'plataforma_id' => $plataforma->id,
                'link_id' => $link->id,
            ])
            ->assertSessionHas('erro', 'Não foi possível registrar o download. Tente novamente.');

        $this->assertSame($antes, Download::count());
    }

    public function test_detalhe_exibe_metodos_ativos_da_plataforma(): void
    {
        $plataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create(['nome' => 'App Metodos Unico '.uniqid()]);
        $app->plataformas()->attach($plataforma->id);

        $this->linkAtivo($app, $plataforma, LinkDownload::METODO_AFTV_NEWS);
        $linkInativo = LinkDownload::factory()->create([
            'aplicativo_id' => $app->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => LinkDownload::METODO_DIRETO,
            'status' => LinkDownload::STATUS_INATIVO,
        ]);

        $this->actingAs($this->usuario())
            ->get(route('catalogo.detalhe', $app))
            ->assertOk()
            ->assertSee('Baixar — AFTV News Downloader')
            ->assertDontSee('Baixar — Download direto')
            ->assertDontSee($linkInativo->url);
    }

    public function test_detalhe_sem_links_mostra_nenhum_metodo_disponivel(): void
    {
        $app = Aplicativo::factory()->create(['nome' => 'App Sem Links Unico '.uniqid()]);

        $this->actingAs($this->usuario())
            ->get(route('catalogo.detalhe', $app))
            ->assertOk()
            ->assertSee('Nenhum método de download disponível para esta plataforma.');
    }

    public function test_detalhe_mostra_mensagem_vazia_para_plataforma_sem_metodos(): void
    {
        $plataformaComLink = Plataforma::factory()->create();
        $plataformaSemLink = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create(['nome' => 'App Plataforma Vazia Unico '.uniqid()]);
        $app->plataformas()->attach([$plataformaComLink->id, $plataformaSemLink->id]);

        $this->linkAtivo($app, $plataformaComLink, LinkDownload::METODO_DIRETO);

        $this->actingAs($this->usuario())
            ->get(route('catalogo.detalhe', $app))
            ->assertOk()
            ->assertSee($plataformaComLink->nome)
            ->assertSee($plataformaSemLink->nome)
            ->assertSee('Nenhum método de download disponível para esta plataforma.');
    }
}
