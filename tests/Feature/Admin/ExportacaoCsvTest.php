<?php

namespace Tests\Feature\Admin;

use App\Models\Aplicativo;
use App\Models\Categoria;
use App\Models\Download;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ExportacaoCsvTest extends TestCase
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

    public function test_visitante_e_redirecionado_para_login_ao_exportar(): void
    {
        $this->get(route('admin.aplicativos.exportar'))->assertRedirect(route('login'));
        $this->get(route('admin.usuarios.exportar'))->assertRedirect(route('login'));
        $this->get(route('admin.relatorios.exportar'))->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_acessa_exportacao(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.aplicativos.exportar'))
            ->assertForbidden();

        $this->actingAs($this->usuarioComum())
            ->get(route('admin.usuarios.exportar'))
            ->assertForbidden();

        $this->actingAs($this->usuarioComum())
            ->get(route('admin.relatorios.exportar'))
            ->assertForbidden();
    }

    public function test_exportacao_de_aplicativos_inclui_dados_e_vinculos_formatados(): void
    {
        $categoria = Categoria::factory()->create(['nome' => 'Categoria CSV '.uniqid()]);
        $plataforma = Plataforma::factory()->create(['nome' => 'Plataforma CSV '.uniqid()]);

        $app = Aplicativo::factory()->create([
            'nome' => 'App Exportado Unico '.uniqid(),
            'descricao' => "Descrição com quebra de linha.\nSegunda linha.",
            'data_atualizacao' => '2026-07-01',
            'link_youtube' => 'https://youtube.com/exemplo',
        ]);

        $app->categorias()->attach($categoria);
        $app->plataformas()->attach($plataforma);

        LinkDownload::factory()->create([
            'aplicativo_id' => $app->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => LinkDownload::METODO_AFTV_NEWS,
            'url' => 'https://download.exemplo/arquivo.apk',
            'status' => LinkDownload::STATUS_ATIVO,
            'ordem' => 1,
        ]);

        $conteudo = $this->actingAs($this->admin())
            ->get(route('admin.aplicativos.exportar'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString(
            'nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download',
            $conteudo
        );
        $this->assertStringContainsString($app->nome, $conteudo);
        $this->assertStringContainsString('2026-07-01', $conteudo);
        $this->assertStringContainsString('https://youtube.com/exemplo', $conteudo);
        $this->assertStringContainsString($categoria->nome, $conteudo);
        $this->assertStringContainsString($plataforma->nome, $conteudo);
        $this->assertStringContainsString(
            $plataforma->nome.';aftv_news;https://download.exemplo/arquivo.apk',
            $conteudo
        );
    }

    public function test_exportacao_de_aplicativos_respeita_filtro_de_busca(): void
    {
        $alvo = Aplicativo::factory()->create(['nome' => 'App Busca Export Unico '.uniqid()]);
        Aplicativo::factory()->create(['nome' => 'Outro App Irrelevante '.uniqid()]);

        $conteudo = $this->actingAs($this->admin())
            ->get(route('admin.aplicativos.exportar', ['busca' => $alvo->nome]))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString($alvo->nome, $conteudo);
        $this->assertStringNotContainsString('Outro App Irrelevante', $conteudo);
    }

    public function test_exportacao_de_usuarios_nunca_inclui_senha_ou_hash(): void
    {
        $usuario = Usuario::factory()->create([
            'nome' => 'Usuario Exportado Unico '.uniqid(),
            'senha_hash' => bcrypt('senha-secreta-teste'),
        ]);

        $conteudo = $this->actingAs($this->admin())
            ->get(route('admin.usuarios.exportar'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('nome;email;perfil;status', $conteudo);
        $this->assertStringContainsString($usuario->email, $conteudo);
        $this->assertStringNotContainsString('senha-secreta-teste', $conteudo);
        $this->assertStringNotContainsString('senha_hash', $conteudo);
    }

    public function test_exportacao_de_downloads_respeita_filtro_de_periodo(): void
    {
        $appNoPeriodo = Aplicativo::factory()->create(['nome' => 'App Download Periodo Unico '.uniqid()]);
        $appForaDoPeriodo = Aplicativo::factory()->create(['nome' => 'App Fora do Periodo Unico '.uniqid()]);

        Download::factory()->create([
            'aplicativo_id' => $appNoPeriodo->id,
            'usuario_id' => $this->usuarioComum()->id,
            'realizado_em' => now(),
        ]);

        Download::factory()->create([
            'aplicativo_id' => $appForaDoPeriodo->id,
            'realizado_em' => now()->subDays(60),
        ]);

        $inicio = now()->subDay()->format('Y-m-d');
        $fim = now()->addDay()->format('Y-m-d');

        $conteudo = $this->actingAs($this->admin())
            ->get(route('admin.relatorios.exportar', [
                'data_inicio' => $inicio,
                'data_fim' => $fim,
            ]))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('aplicativo;usuario;plataforma;metodo;realizado_em', $conteudo);
        $this->assertStringContainsString($appNoPeriodo->nome, $conteudo);
        $this->assertStringNotContainsString($appForaDoPeriodo->nome, $conteudo);
    }

    public function test_exportacao_de_downloads_vazia_contem_apenas_cabecalho(): void
    {
        $appSemDownloads = Aplicativo::factory()->create(['nome' => 'App Sem Downloads CSV '.uniqid()]);

        $conteudo = $this->actingAs($this->admin())
            ->get(route('admin.relatorios.exportar', ['aplicativo' => $appSemDownloads->id]))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('aplicativo;usuario;plataforma;metodo;realizado_em', $conteudo);
        $this->assertStringNotContainsString($appSemDownloads->nome.';', $conteudo);
    }
}
