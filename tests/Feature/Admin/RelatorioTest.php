<?php

namespace Tests\Feature\Admin;

use App\Models\Aplicativo;
use App\Models\Download;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RelatorioTest extends TestCase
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

    public function test_visitante_e_redirecionado_para_login_ao_acessar_relatorio(): void
    {
        $this->get(route('admin.relatorios.index'))->assertRedirect(route('login'));
    }

    public function test_visitante_e_redirecionado_para_login_ao_acessar_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_acessa_relatorio(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.relatorios.index'))
            ->assertForbidden();
    }

    public function test_usuario_comum_nao_acessa_dashboard(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_administrador_acessa_relatorio_com_historico(): void
    {
        $app = Aplicativo::factory()->create(['nome' => 'App Relatorio Unico '.uniqid()]);
        $usuario = $this->usuarioComum();
        $plataforma = Plataforma::factory()->create(['nome' => 'Plataforma Relatorio Unica '.uniqid()]);

        Download::factory()->create([
            'aplicativo_id' => $app->id,
            'usuario_id' => $usuario->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => LinkDownload::METODO_NTDOWN,
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.relatorios.index'))
            ->assertOk()
            ->assertSee('Relatório de downloads')
            ->assertSee($app->nome)
            ->assertSee($usuario->nome)
            ->assertSee('NTDOWN')
            ->assertSee('Histórico completo');
    }

    public function test_administrador_acessa_dashboard_com_indicadores(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Administração')
            ->assertSee('Aplicativos mais utilizados')
            ->assertSee('Relatórios');
    }

    public function test_dashboard_mostra_aplicativos_mais_utilizados(): void
    {
        $app = Aplicativo::factory()->create(['nome' => 'App Dashboard Top '.uniqid()]);
        Download::factory()->count(3)->create(['aplicativo_id' => $app->id]);

        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($app->nome);
    }

    public function test_filtro_por_periodo_retorna_downloads_do_periodo(): void
    {
        $appAntigo = Aplicativo::factory()->create();
        $appRecente = Aplicativo::factory()->create();

        Download::factory()->create([
            'aplicativo_id' => $appAntigo->id,
            'realizado_em' => now()->subDays(60),
        ]);

        Download::factory()->create([
            'aplicativo_id' => $appRecente->id,
            'realizado_em' => now(),
        ]);

        $inicio = now()->subDay()->format('Y-m-d');
        $fim = now()->addDay()->format('Y-m-d');

        $ids = Download::query()
            ->filtros(['data_inicio' => $inicio, 'data_fim' => $fim])
            ->pluck('aplicativo_id')
            ->all();

        $this->assertContains($appRecente->id, $ids);
        $this->assertNotContains($appAntigo->id, $ids);
    }

    public function test_filtro_por_plataforma_retorna_somente_da_plataforma(): void
    {
        $plataformaAlvo = Plataforma::factory()->create();
        $plataformaOutra = Plataforma::factory()->create();

        $appAlvo = Aplicativo::factory()->create();
        $appOutro = Aplicativo::factory()->create();

        Download::factory()->create([
            'aplicativo_id' => $appAlvo->id,
            'plataforma_id' => $plataformaAlvo->id,
        ]);

        Download::factory()->create([
            'aplicativo_id' => $appOutro->id,
            'plataforma_id' => $plataformaOutra->id,
        ]);

        $ids = Download::query()
            ->filtros(['plataforma' => $plataformaAlvo->id])
            ->pluck('aplicativo_id')
            ->all();

        $this->assertContains($appAlvo->id, $ids);
        $this->assertNotContains($appOutro->id, $ids);
    }

    public function test_filtro_por_metodo_retorna_somente_do_metodo(): void
    {
        $appNtdown = Aplicativo::factory()->create();
        $appDireto = Aplicativo::factory()->create();

        Download::factory()->create([
            'aplicativo_id' => $appNtdown->id,
            'metodo' => LinkDownload::METODO_NTDOWN,
        ]);

        Download::factory()->create([
            'aplicativo_id' => $appDireto->id,
            'metodo' => LinkDownload::METODO_DIRETO,
        ]);

        $ids = Download::query()
            ->filtros(['metodo' => LinkDownload::METODO_NTDOWN])
            ->pluck('aplicativo_id')
            ->all();

        $this->assertContains($appNtdown->id, $ids);
        $this->assertNotContains($appDireto->id, $ids);
    }

    public function test_filtro_por_usuario_retorna_somente_do_usuario(): void
    {
        $usuarioAlvo = $this->usuarioComum();
        $usuarioOutro = $this->usuarioComum();

        $appAlvo = Aplicativo::factory()->create();
        $appOutro = Aplicativo::factory()->create();

        Download::factory()->create([
            'aplicativo_id' => $appAlvo->id,
            'usuario_id' => $usuarioAlvo->id,
        ]);

        Download::factory()->create([
            'aplicativo_id' => $appOutro->id,
            'usuario_id' => $usuarioOutro->id,
        ]);

        $ids = Download::query()
            ->filtros(['usuario' => $usuarioAlvo->id])
            ->pluck('aplicativo_id')
            ->all();

        $this->assertContains($appAlvo->id, $ids);
        $this->assertNotContains($appOutro->id, $ids);
    }

    public function test_filtro_por_aplicativo_filtra_historico_e_total_exibido(): void
    {
        $appAlvo = Aplicativo::factory()->create(['nome' => 'App Filtro Relatorio Alvo '.uniqid()]);
        $appOutro = Aplicativo::factory()->create();

        Download::factory()->count(3)->create(['aplicativo_id' => $appAlvo->id]);
        Download::factory()->create(['aplicativo_id' => $appOutro->id]);

        $total = Download::query()->filtros(['aplicativo' => $appAlvo->id])->count();
        $this->assertSame(3, $total);

        $this->actingAs($this->admin())
            ->get(route('admin.relatorios.index', ['aplicativo' => $appAlvo->id]))
            ->assertOk()
            ->assertSee($appAlvo->nome)
            ->assertSee('3 downloads registrados no período filtrado');
    }

    public function test_ranking_mais_baixados_ordena_por_total(): void
    {
        $appMuitos = Aplicativo::factory()->create(['nome' => 'App Ranking Muitos '.uniqid()]);
        $appPoucos = Aplicativo::factory()->create(['nome' => 'App Ranking Poucos '.uniqid()]);

        Download::factory()->count(3)->create(['aplicativo_id' => $appMuitos->id]);
        Download::factory()->create(['aplicativo_id' => $appPoucos->id]);

        $this->actingAs($this->admin())
            ->get(route('admin.relatorios.index'))
            ->assertOk()
            ->assertSeeInOrder([$appMuitos->nome, $appPoucos->nome]);
    }

    public function test_agregados_por_usuario_plataforma_e_metodo_exibem_totais(): void
    {
        $usuario = $this->usuarioComum();
        $plataforma = Plataforma::factory()->create(['nome' => 'Plataforma Agregado Unica '.uniqid()]);
        $app = Aplicativo::factory()->create(['nome' => 'App Agregado Unico '.uniqid()]);

        Download::factory()->count(2)->create([
            'aplicativo_id' => $app->id,
            'usuario_id' => $usuario->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => LinkDownload::METODO_AFTV_NEWS,
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.relatorios.index', ['aplicativo' => $app->id]))
            ->assertOk()
            ->assertSee('Downloads por usuário')
            ->assertSee('Downloads por plataforma')
            ->assertSee('Downloads por método')
            ->assertSee($usuario->nome)
            ->assertSee($plataforma->nome)
            ->assertSee(\App\Models\LinkDownload::rotulosMetodos()[LinkDownload::METODO_AFTV_NEWS]);
    }

    public function test_filtro_sem_resultado_mostra_estado_vazio(): void
    {
        $app = Aplicativo::factory()->create(['nome' => 'App Sem Downloads Unico '.uniqid()]);

        $this->actingAs($this->admin())
            ->get(route('admin.relatorios.index', ['aplicativo' => $app->id]))
            ->assertOk()
            ->assertSee('Nenhum dado para os filtros informados.');
    }
}
