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

    public function test_detalhe_exibe_plataformas_para_escolha(): void
    {
        $plataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create(['nome' => 'App Metodos Unico '.uniqid()]);
        $app->plataformas()->attach($plataforma->id);

        $this->linkAtivo($app, $plataforma, LinkDownload::METODO_AFTV_NEWS);

        $this->actingAs($this->usuario())
            ->get(route('catalogo.detalhe', $app))
            ->assertOk()
            ->assertSee('Escolha a plataforma')
            ->assertSee($plataforma->nome);
    }

    public function test_passo_metodo_exibe_apenas_metodos_ativos_da_plataforma(): void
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
            ->get(route('catalogo.stepper.metodo', [$app, $plataforma]))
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
            ->assertSee('Nenhum método de download disponível para este aplicativo.');
    }

    public function test_passo_metodo_sem_links_mostra_mensagem_da_plataforma(): void
    {
        $plataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create(['nome' => 'App Plataforma Vazia Unico '.uniqid()]);
        $app->plataformas()->attach($plataforma->id);

        $this->actingAs($this->usuario())
            ->get(route('catalogo.stepper.metodo', [$app, $plataforma]))
            ->assertOk()
            ->assertSee('Nenhum método de download disponível para esta plataforma.');
    }

    public function test_passo_metodo_de_plataforma_nao_compativel_retorna_404(): void
    {
        $plataformaCompativel = Plataforma::factory()->create();
        $plataformaFora = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create();
        $app->plataformas()->attach($plataformaCompativel->id);

        $this->actingAs($this->usuario())
            ->get(route('catalogo.stepper.metodo', [$app, $plataformaFora]))
            ->assertNotFound();
    }

    public function test_download_direto_registra_com_primeiro_metodo_e_redireciona(): void
    {
        $usuario = $this->usuario();
        $plataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create(['nome' => 'App Direto Unico '.uniqid()]);
        $app->plataformas()->attach($plataforma->id);

        $segundo = $this->linkAtivo($app, $plataforma, LinkDownload::METODO_AFTV_NEWS, 'https://externo.example.com/segundo');
        $segundo->ordem = 2;
        $segundo->save();
        $primeiro = $this->linkAtivo($app, $plataforma, LinkDownload::METODO_NTDOWN, 'https://externo.example.com/primeiro');
        $primeiro->ordem = 1;
        $primeiro->save();

        $this->actingAs($usuario)
            ->post(route('catalogo.baixar.direto', $app))
            ->assertRedirect('https://externo.example.com/primeiro');

        $this->assertDatabaseHas('downloads', [
            'usuario_id' => $usuario->id,
            'aplicativo_id' => $app->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => LinkDownload::METODO_NTDOWN,
        ]);
    }

    public function test_download_direto_sem_links_mostra_erro_e_nao_registra(): void
    {
        $usuario = $this->usuario();
        $app = Aplicativo::factory()->create();
        $antes = Download::count();

        $this->actingAs($usuario)
            ->from(route('home'))
            ->post(route('catalogo.baixar.direto', $app))
            ->assertSessionHas('erro', 'Nenhum método de download disponível para este aplicativo.');

        $this->assertSame($antes, Download::count());
    }

    public function test_download_direto_de_aplicativo_inativo_retorna_404(): void
    {
        $usuario = $this->usuario();
        $plataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->inativo()->create();
        $this->linkAtivo($app, $plataforma);
        $antes = Download::count();

        $this->actingAs($usuario)
            ->post(route('catalogo.baixar.direto', $app))
            ->assertNotFound();

        $this->assertSame($antes, Download::count());
    }

    public function test_home_exibe_botoes_download_direto_e_escolher_opcao(): void
    {
        $app = Aplicativo::factory()->create(['nome' => 'App Botoes Card Unico '.uniqid()]);

        $this->actingAs($this->usuario())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Download direto')
            ->assertSee('Escolher opção')
            ->assertSee(route('catalogo.detalhe', $app), false);
    }
}
