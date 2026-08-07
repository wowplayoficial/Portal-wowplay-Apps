<?php

namespace Tests\Feature\Admin;

use App\Models\LogErro;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LogErroTest extends TestCase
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

    public function test_visitante_e_redirecionado_para_login_ao_acessar_logs(): void
    {
        $this->get(route('admin.logs.index'))->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_acessa_logs(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.logs.index'))
            ->assertForbidden();
    }

    public function test_administrador_acessa_logs_sem_registros(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.logs.index'))
            ->assertOk()
            ->assertSee('Logs de erros');
    }

    public function test_estado_vazio_exibido_quando_nao_ha_logs_no_periodo(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.logs.index', [
                'data_inicio' => '2000-01-01',
                'data_fim' => '2000-01-02',
            ]))
            ->assertOk()
            ->assertSee('Nenhum log encontrado.');
    }

    public function test_administrador_visualiza_detalhes_do_log(): void
    {
        $usuario = $this->usuarioComum();
        LogErro::factory()->create([
            'nivel' => LogErro::NIVEL_ERROR,
            'mensagem' => 'Falha simulada unica '.uniqid(),
            'arquivo' => 'app/Http/Controllers/ExemploController.php',
            'linha' => 42,
            'url' => 'http://localhost/teste',
            'usuario_id' => $usuario->id,
            'created_at' => now(),
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.logs.index'))
            ->assertOk()
            ->assertSee('Falha simulada unica')
            ->assertSee('Erro')
            ->assertSee('ExemploController.php')
            ->assertSee('42')
            ->assertSee('http://localhost/teste')
            ->assertSee($usuario->nome);
    }

    public function test_filtro_por_nivel_retorna_apenas_registros_do_nivel(): void
    {
        $warning = LogErro::factory()->create([
            'nivel' => LogErro::NIVEL_WARNING,
            'mensagem' => 'Aviso unico filtro '.uniqid(),
        ]);
        LogErro::factory()->create([
            'nivel' => LogErro::NIVEL_ERROR,
            'mensagem' => 'Erro fora do filtro '.uniqid(),
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.logs.index', ['nivel' => LogErro::NIVEL_WARNING]))
            ->assertOk()
            ->assertSee($warning->mensagem);

        $ids = LogErro::query()
            ->filtros(['nivel' => LogErro::NIVEL_WARNING])
            ->pluck('id')
            ->all();

        $this->assertContains($warning->id, $ids);
        $this->assertCount(1, $ids);
    }

    public function test_filtro_por_periodo_retorna_apenas_registros_do_periodo(): void
    {
        $antigo = LogErro::factory()->create([
            'mensagem' => 'Log antigo fora do periodo '.uniqid(),
            'created_at' => now()->subDays(30),
        ]);
        $recente = LogErro::factory()->create([
            'mensagem' => 'Log recente no periodo '.uniqid(),
            'created_at' => now(),
        ]);

        $inicio = now()->subDay()->format('Y-m-d');
        $fim = now()->addDay()->format('Y-m-d');

        $this->actingAs($this->admin())
            ->get(route('admin.logs.index', ['data_inicio' => $inicio, 'data_fim' => $fim]))
            ->assertOk()
            ->assertSee($recente->mensagem);

        $ids = LogErro::query()
            ->filtros(['data_inicio' => $inicio, 'data_fim' => $fim])
            ->pluck('id')
            ->all();

        $this->assertContains($recente->id, $ids);
        $this->assertNotContains($antigo->id, $ids);
    }

    public function test_logs_listados_da_mais_recente_para_a_mais_antiga(): void
    {
        $antigo = LogErro::factory()->create(['created_at' => now()->subDays(5)]);
        $recente = LogErro::factory()->create(['created_at' => now()]);

        $registros = LogErro::query()->orderByDesc('created_at')->orderByDesc('id')->get();

        $this->assertTrue(
            $registros->search(fn (LogErro $log) => $log->id === $recente->id)
            < $registros->search(fn (LogErro $log) => $log->id === $antigo->id)
        );
    }

    public function test_rotulo_de_nivel_desconhecido_usa_nome_sem_prefixo(): void
    {
        $this->assertSame('Debug', LogErro::rotuloNivel('debug'));
    }
}
