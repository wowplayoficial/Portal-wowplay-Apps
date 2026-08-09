<?php

namespace Tests\Feature;

use App\Models\Aplicativo;
use App\Models\Configuracao;
use App\Models\LogErro;
use App\Models\Usuario;
use App\Services\ConfiguracoesService;
use App\Services\ExclusaoService;
use App\Services\LogErroService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Mockery;
use PDOException;
use Tests\TestCase;

class RecursosEstruturaisTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Cria um aplicativo de teste com o mínimo de campos do FSD.
     */
    private function criarAplicativo(array $atributos = []): Aplicativo
    {
        return Aplicativo::create(array_merge([
            'nome' => 'App '.uniqid(),
            'descricao' => 'Descrição de teste',
            'versao' => '1.0.0',
            'data_atualizacao' => now()->toDateString(),
            'status' => Aplicativo::STATUS_ATIVO,
        ], $atributos));
    }

    public function test_auditoria_preenche_created_by_e_updated_by_automaticamente(): void
    {
        $admin = Usuario::factory()->administrador()->create();

        $this->actingAs($admin);

        $aplicativo = $this->criarAplicativo();

        $this->assertSame($admin->id, $aplicativo->created_by);
        $this->assertSame($admin->id, $aplicativo->updated_by);
    }

    public function test_auditoria_nao_sobrescreve_created_by_definido(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        $outroUsuario = Usuario::factory()->create();

        $this->actingAs($admin);

        $aplicativo = $this->criarAplicativo(['created_by' => $outroUsuario->id]);

        $this->assertSame($outroUsuario->id, $aplicativo->created_by);
        $this->assertSame($admin->id, $aplicativo->updated_by);
    }

    public function test_auditoria_sem_usuario_autenticado_nao_preenche_auditoria(): void
    {
        $aplicativo = $this->criarAplicativo();

        $this->assertNull($aplicativo->created_by);
        $this->assertNull($aplicativo->updated_by);
    }

    public function test_auditoria_atualiza_updated_by_no_update(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        $this->actingAs($admin);

        $aplicativo = $this->criarAplicativo();
        $aplicativo->update(['nome' => 'Nome Atualizado']);

        $this->assertSame($admin->id, $aplicativo->refresh()->updated_by);
    }

    public function test_configuracoes_service_usa_fallback_para_chave_ausente(): void
    {
        Configuracao::where('chave', Configuracao::CHAVE_NOME_SISTEMA)->delete();

        $this->app->forgetInstance(ConfiguracoesService::class);
        $servico = app(ConfiguracoesService::class);

        $this->assertSame(
            (string) config('config.configuracoes_padrao.nome_sistema'),
            $servico->get(Configuracao::CHAVE_NOME_SISTEMA)
        );
    }

    public function test_configuracoes_service_salva_e_recupera_valor(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        $this->actingAs($admin);

        $servico = app(ConfiguracoesService::class);
        $chave = Configuracao::CHAVE_EMAIL_CONTATO.'_'.uniqid();

        $servico->definir($chave, 'contato@hub.local');

        $this->assertSame('contato@hub.local', $servico->get($chave));

        $registro = Configuracao::where('chave', $chave)->first();
        $this->assertSame($admin->id, $registro->created_by);
        $this->assertSame($admin->id, $registro->updated_by);
    }

    public function test_configuracoes_service_valores_numericos(): void
    {
        $servico = app(ConfiguracoesService::class);
        $chave = Configuracao::CHAVE_LIMITE_TENTATIVAS_LOGIN.'_'.uniqid();

        $this->assertSame(5, $servico->getInt($chave, 5));

        $servico->definir($chave, '7');

        $this->assertSame(7, $servico->getInt($chave, 5));
    }

    public function test_log_erro_registra_em_banco(): void
    {
        app(LogErroService::class)->registrar('error', 'Mensagem de erro de teste');

        $this->assertDatabaseHas('logs_erros', [
            'nivel' => 'error',
            'mensagem' => 'Mensagem de erro de teste',
        ]);
    }

    public function test_log_erro_registra_usuario_autenticado(): void
    {
        $usuario = Usuario::factory()->create();
        $this->actingAs($usuario);

        app(LogErroService::class)->registrarExcecao(new \RuntimeException('Falha com usuário'));

        $this->assertDatabaseHas('logs_erros', [
            'mensagem' => 'Falha com usuário',
            'usuario_id' => $usuario->id,
        ]);
    }

    public function test_log_erro_com_banco_indisponivel_grava_em_arquivo(): void
    {
        $mock = Mockery::mock(LogErro::class)->makePartial();
        $mock->shouldReceive('create')->once()->andThrow(new PDOException('Conexão recusada (simulada)'));

        Log::shouldReceive('channel')->with('daily')->once()->andReturnSelf();
        Log::shouldReceive('error')->once();

        $servico = new LogErroService($mock);
        $servico->registrar('error', 'Erro com banco indisponível');
    }

    public function test_erro_nao_tratado_retorna_mensagem_generica_e_registra_log(): void
    {
        Route::get('/teste-erro-500', fn () => throw new \RuntimeException('Falha interna simulada'));

        config(['app.debug' => false]);

        $this->get('/teste-erro-500')
            ->assertStatus(500)
            ->assertSee('Ocorreu um erro inesperado');

        $this->assertDatabaseHas('logs_erros', [
            'nivel' => 'error',
            'mensagem' => 'Falha interna simulada',
        ]);
    }

    public function test_erro_404_nao_gera_registro_de_log(): void
    {
        config(['app.debug' => false]);

        $antes = LogErro::count();

        $this->get('/rota-que-nao-existe')->assertNotFound();

        $this->assertSame($antes, LogErro::count());
    }

    public function test_exclusao_definitiva_requer_confirmacao_explicita(): void
    {
        $aplicativo = $this->criarAplicativo();
        $servico = app(ExclusaoService::class);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(ExclusaoService::ERRO_CONFIRMACAO);

        $servico->excluirDefinitivamente($aplicativo);
    }

    public function test_exclusao_definitiva_confirmada_remove_o_registro(): void
    {
        $aplicativo = $this->criarAplicativo();
        $id = $aplicativo->id;

        app(ExclusaoService::class)->excluirDefinitivamente($aplicativo, true);

        $this->assertNull(Aplicativo::withTrashed()->find($id));
    }

    public function test_soft_delete_e_restauracao_pelo_servico(): void
    {
        $aplicativo = $this->criarAplicativo();
        $id = $aplicativo->id;
        $servico = app(ExclusaoService::class);

        $servico->excluir($aplicativo);

        $this->assertNull(Aplicativo::find($id));
        $this->assertNotNull(Aplicativo::withTrashed()->find($id));

        $servico->restaurar(Aplicativo::withTrashed()->find($id));

        $this->assertNotNull(Aplicativo::find($id));
    }
}
