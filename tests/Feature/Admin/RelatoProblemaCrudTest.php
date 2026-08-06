<?php

namespace Tests\Feature\Admin;

use App\Models\Aplicativo;
use App\Models\RelatoProblema;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RelatoProblemaCrudTest extends TestCase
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

    public function test_visitante_e_redirecionado_para_login_ao_acessar_lista(): void
    {
        $this->get(route('admin.relatos.index'))->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_acessa_gestao_de_relatos(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.relatos.index'))
            ->assertForbidden();
    }

    public function test_administrador_acessa_lista_de_relatos(): void
    {
        $relato = RelatoProblema::factory()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.relatos.index'))
            ->assertOk()
            ->assertSee('Relatos de problemas')
            ->assertSee($relato->descricao);
    }

    public function test_filtro_por_status_retorna_somente_relatos_correspondentes(): void
    {
        $admin = $this->admin();
        $aberto = RelatoProblema::factory()->create(['descricao' => 'Aberto exclusivo '.uniqid()]);
        $resolvido = RelatoProblema::factory()->resolvido()->create(['descricao' => 'Resolvido exclusivo '.uniqid()]);

        $this->actingAs($admin)
            ->get(route('admin.relatos.index', ['status' => RelatoProblema::STATUS_RESOLVIDO]))
            ->assertOk()
            ->assertSee($resolvido->descricao)
            ->assertDontSee($aberto->descricao);
    }

    public function test_filtro_por_aplicativo_retorna_somente_relatos_do_aplicativo(): void
    {
        $admin = $this->admin();
        $appAlvo = Aplicativo::factory()->create(['nome' => 'App Filtro Relato Unico '.uniqid()]);
        $appOutro = Aplicativo::factory()->create();

        $doAlvo = RelatoProblema::factory()->create([
            'aplicativo_id' => $appAlvo->id,
            'descricao' => 'Do aplicativo alvo '.uniqid(),
        ]);

        RelatoProblema::factory()->create([
            'aplicativo_id' => $appOutro->id,
            'descricao' => 'De outro aplicativo '.uniqid(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.relatos.index', ['aplicativo' => $appAlvo->id]))
            ->assertOk()
            ->assertSee($doAlvo->descricao)
            ->assertDontSee('De outro aplicativo');
    }

    public function test_filtro_por_periodo_retorna_relatos_do_periodo(): void
    {
        $admin = $this->admin();

        $antigo = RelatoProblema::factory()->create([
            'created_at' => now()->subDays(30),
            'descricao' => 'Relato antigo excluído do filtro '.uniqid(),
        ]);

        $recente = RelatoProblema::factory()->create([
            'created_at' => now(),
            'descricao' => 'Relato recente do período '.uniqid(),
        ]);

        $inicio = now()->subDay()->format('Y-m-d');
        $fim = now()->addDay()->format('Y-m-d');

        $this->actingAs($admin)
            ->get(route('admin.relatos.index', ['data_inicio' => $inicio, 'data_fim' => $fim]))
            ->assertOk()
            ->assertSee($recente->descricao)
            ->assertDontSee($antigo->descricao);
    }

    public function test_filtro_sem_resultado_mostra_estado_vazio(): void
    {
        RelatoProblema::factory()->create(['descricao' => 'Relato aberto existente '.uniqid()]);

        $this->actingAs($this->admin())
            ->get(route('admin.relatos.index', ['status' => RelatoProblema::STATUS_RESOLVIDO]))
            ->assertOk()
            ->assertSee('Nenhum relato encontrado');
    }

    public function test_administrador_responde_e_altera_status(): void
    {
        $admin = $this->admin();
        $relato = RelatoProblema::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.relatos.responder', $relato))
            ->put(route('admin.relatos.atualizar', $relato), [
                'status' => RelatoProblema::STATUS_EM_ANALISE,
                'resposta' => 'Estamos verificando o problema.',
            ])
            ->assertRedirect(route('admin.relatos.index'))
            ->assertSessionHas('sucesso');

        $relato->refresh();
        $this->assertSame(RelatoProblema::STATUS_EM_ANALISE, $relato->status);
        $this->assertSame('Estamos verificando o problema.', $relato->resposta);
        $this->assertSame($admin->id, $relato->respondido_por);
        $this->assertNotNull($relato->respondido_em);
        $this->assertSame($admin->id, $relato->updated_by);
    }

    public function test_administrador_avanca_ate_resolvido(): void
    {
        $admin = $this->admin();
        $relato = RelatoProblema::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.relatos.atualizar', $relato), [
                'status' => RelatoProblema::STATUS_RESOLVIDO,
                'resposta' => 'Corrigido na nova versão.',
            ])
            ->assertRedirect(route('admin.relatos.index'));

        $this->assertSame(RelatoProblema::STATUS_RESOLVIDO, $relato->refresh()->status);
    }

    public function test_administrador_nao_pode_retroceder_status(): void
    {
        $admin = $this->admin();
        $relato = RelatoProblema::factory()->resolvido()->create();

        $this->actingAs($admin)
            ->from(route('admin.relatos.responder', $relato))
            ->put(route('admin.relatos.atualizar', $relato), [
                'status' => RelatoProblema::STATUS_ABERTO,
                'resposta' => 'Tentativa de retrocesso.',
            ])
            ->assertSessionHas('erro');

        $this->assertSame(RelatoProblema::STATUS_RESOLVIDO, $relato->refresh()->status);
    }

    public function test_status_invalido_e_rejeitado(): void
    {
        $admin = $this->admin();
        $relato = RelatoProblema::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.relatos.responder', $relato))
            ->put(route('admin.relatos.atualizar', $relato), [
                'status' => 'status-invalido',
                'resposta' => 'Sem status válido.',
            ])
            ->assertSessionHasErrors(['status']);
    }

    public function test_usuario_comum_nao_pode_salvar_resposta(): void
    {
        $relato = RelatoProblema::factory()->create();

        $this->actingAs($this->usuarioComum())
            ->put(route('admin.relatos.atualizar', $relato), [
                'status' => RelatoProblema::STATUS_EM_ANALISE,
                'resposta' => 'Tentativa de usuário comum.',
            ])
            ->assertForbidden();
    }

    public function test_exclusao_do_relato_aplica_soft_delete(): void
    {
        $admin = $this->admin();
        $relato = RelatoProblema::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.relatos.destroy', $relato))
            ->assertRedirect(route('admin.relatos.index'))
            ->assertSessionHas('sucesso');

        $this->assertNull(RelatoProblema::find($relato->id));
        $this->assertNotNull(RelatoProblema::withTrashed()->find($relato->id));
    }

    public function test_auditoria_registra_quem_criou_o_relato(): void
    {
        $usuario = $this->usuarioComum();
        $app = Aplicativo::factory()->create();

        $this->actingAs($usuario)
            ->post(route('relatos.enviar', $app), ['descricao' => 'Relato auditado.'])
            ->assertRedirect(route('relatos.meus'));

        $relato = RelatoProblema::where('aplicativo_id', $app->id)->first();
        $this->assertSame($usuario->id, $relato->created_by);
    }
}
