<?php

namespace Tests\Feature\Admin;

use App\Models\Configuracao;
use App\Models\Usuario;
use App\Services\ConfiguracoesService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ConfiguracoesTest extends TestCase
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

    public function test_visitante_e_redirecionado_para_login_ao_acessar_configuracoes(): void
    {
        $this->get(route('admin.configuracoes.index'))->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_acessa_configuracoes(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.configuracoes.index'))
            ->assertForbidden();
    }

    public function test_administrador_acessa_tela_de_configuracoes(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.configuracoes.index'))
            ->assertOk()
            ->assertSee('Configurações')
            ->assertSee('Nome do sistema')
            ->assertSee('E-mail de contato')
            ->assertSee('Tempo de sessão')
            ->assertSee('Limite de tentativas de login')
            ->assertSee('Logo do sistema');
    }

    public function test_administrador_salva_configuracoes_e_refletem_na_tela(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.configuracoes.salvar'), [
                'nome_sistema' => 'HUB Teste '.uniqid(),
                'email_contato' => 'contato@teste.local',
                'tempo_sessao' => 90,
                'limite_tentativas_login' => 3,
            ])
            ->assertRedirect(route('admin.configuracoes.index'));

        $this->assertSame('contato@teste.local', Configuracao::valor(Configuracao::CHAVE_EMAIL_CONTATO));
        $this->assertSame('90', Configuracao::valor(Configuracao::CHAVE_TEMPO_SESSAO));
        $this->assertSame('3', Configuracao::valor(Configuracao::CHAVE_LIMITE_TENTATIVAS_LOGIN));
    }

    public function test_validacao_rejeita_email_invalido(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.configuracoes.salvar'), [
                'nome_sistema' => 'HUB',
                'email_contato' => 'email-invalido',
                'tempo_sessao' => 60,
                'limite_tentativas_login' => 5,
            ])
            ->assertSessionHasErrors('email_contato');
    }

    public function test_validacao_rejeita_nome_obrigatorio(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.configuracoes.salvar'), [
                'nome_sistema' => '',
                'email_contato' => '',
                'tempo_sessao' => 60,
                'limite_tentativas_login' => 5,
            ])
            ->assertSessionHasErrors('nome_sistema');
    }

    public function test_validacao_rejeita_valores_nao_numericos(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.configuracoes.salvar'), [
                'nome_sistema' => 'HUB',
                'email_contato' => '',
                'tempo_sessao' => 'abc',
                'limite_tentativas_login' => -1,
            ])
            ->assertSessionHasErrors(['tempo_sessao', 'limite_tentativas_login']);
    }

    public function test_administrador_envia_logo_personalizada(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $arquivo = UploadedFile::fake()->image('logo-hub.png', 400, 200);

        $this->actingAs($admin)
            ->post(route('admin.configuracoes.logo.enviar'), ['logo' => $arquivo])
            ->assertRedirect(route('admin.configuracoes.index'));

        $valor = Configuracao::valor(Configuracao::CHAVE_LOGO);
        $this->assertNotNull($valor);
        $this->assertStringStartsWith(ConfiguracoesService::PREFIXO_LOGO_STORAGE, $valor);

        $caminho = substr($valor, strlen(ConfiguracoesService::PREFIXO_LOGO_STORAGE));
        Storage::disk('local')->assertExists($caminho);
    }

    public function test_logo_personalizada_e_exibida_pela_rota_autenticada(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $arquivo = UploadedFile::fake()->image('logo-hub.png');

        $this->actingAs($admin)
            ->post(route('admin.configuracoes.logo.enviar'), ['logo' => $arquivo]);

        $this->actingAs($admin)
            ->get(route('configuracoes.logo'))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_rota_da_logo_requer_autenticacao(): void
    {
        $this->get(route('configuracoes.logo'))->assertRedirect(route('login'));
    }

    public function test_administrador_remove_logo_personalizada_e_restaura_padrao(): void
    {
        Storage::fake('local');

        $admin = $this->admin();
        $arquivo = UploadedFile::fake()->image('logo-hub.png');

        $this->actingAs($admin)
            ->post(route('admin.configuracoes.logo.enviar'), ['logo' => $arquivo]);

        $valor = Configuracao::valor(Configuracao::CHAVE_LOGO);
        $caminho = substr($valor, strlen(ConfiguracoesService::PREFIXO_LOGO_STORAGE));

        $this->actingAs($admin)
            ->delete(route('admin.configuracoes.logo.remover'))
            ->assertRedirect(route('admin.configuracoes.index'));

        $this->assertSame(
            config('config.configuracoes_padrao.logo'),
            Configuracao::valor(Configuracao::CHAVE_LOGO)
        );
        Storage::disk('local')->assertMissing($caminho);
    }

    public function test_upload_de_logo_rejeita_arquivo_nao_imagem(): void
    {
        Storage::fake('local');

        $this->actingAs($this->admin())
            ->post(route('admin.configuracoes.logo.enviar'), [
                'logo' => UploadedFile::fake()->create('logo.txt', 100),
            ])
            ->assertSessionHasErrors('logo');
    }

    public function test_servico_usa_fallback_do_logo_padrao(): void
    {
        Configuracao::where('chave', Configuracao::CHAVE_LOGO)->delete();
        app()->forgetInstance(ConfiguracoesService::class);
        $servico = app(ConfiguracoesService::class);

        $this->assertSame(
            asset(config('config.configuracoes_padrao.logo')),
            $servico->urlLogo()
        );
    }
}
