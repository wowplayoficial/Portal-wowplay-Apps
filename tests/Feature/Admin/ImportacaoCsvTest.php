<?php

namespace Tests\Feature\Admin;

use App\Models\Aplicativo;
use App\Models\Categoria;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Tests\TestCase;

class ImportacaoCsvTest extends TestCase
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

    /**
     * Garante a existência das categorias e plataformas fixas do sistema
     * (o seed as cria na instalação; aqui são garantidas para o teste).
     */
    private function criarFixas(): void
    {
        foreach (['TV Box', 'Fire Stick / Google TV', 'Computador', 'Mobile'] as $nome) {
            Categoria::firstOrCreate(['nome' => $nome], ['slug' => Str::slug($nome)]);
            Plataforma::firstOrCreate(['nome' => $nome], ['slug' => Str::slug($nome)]);
        }
    }

    private function uploadCsv(string $conteudo, string $nome = 'aplicativos.csv'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nome, $conteudo);
    }

    public function test_visitante_e_redirecionado_para_login_na_importacao(): void
    {
        $this->get(route('admin.importacoes.index'))->assertRedirect(route('login'));
        $this->get(route('admin.importacoes.modelo'))->assertRedirect(route('login'));

        $this->post(route('admin.importacoes.importar'), [
            'arquivo' => $this->uploadCsv(''),
        ])->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_acessa_importacao(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.importacoes.index'))
            ->assertForbidden();

        $this->actingAs($this->usuarioComum())
            ->get(route('admin.importacoes.modelo'))
            ->assertForbidden();

        $this->actingAs($this->usuarioComum())
            ->post(route('admin.importacoes.importar'), [
                'arquivo' => $this->uploadCsv(''),
            ])
            ->assertForbidden();
    }

    public function test_administrador_acessa_a_tela_de_importacao(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.importacoes.index'))
            ->assertOk()
            ->assertSee('Importação de aplicativos')
            ->assertSee('Baixar modelo de referência');
    }

    public function test_modelo_de_referencia_contem_cabecalho_e_linha_de_exemplo(): void
    {
        $conteudo = $this->actingAs($this->admin())
            ->get(route('admin.importacoes.modelo'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString(
            'nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download',
            $conteudo
        );
        $this->assertStringContainsString('Nome do aplicativo', $conteudo);
        $this->assertStringContainsString('Mobile;direto;https://exemplo.com/app.apk', $conteudo);
    }

    public function test_importacao_valida_cria_aplicativo_com_vinculos_links_e_auditoria(): void
    {
        $this->criarFixas();
        $admin = $this->admin();

        $nome = 'App Importado Unico '.uniqid();
        $csv = "nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download\n"
            ."{$nome};Descrição do aplicativo importado.;2.0.1;2026-08-01;;https://youtube.com/exemplo;;\"TV Box;Mobile\";\"Computador;Mobile\";\"Mobile;direto;https://exemplo.com/app.apk|Computador;ntdown;https://exemplo.com/app2.apk\"";

        $resposta = $this->actingAs($admin)
            ->from(route('admin.importacoes.index'))
            ->post(route('admin.importacoes.importar'), ['arquivo' => $this->uploadCsv($csv)]);

        $resposta->assertRedirect(route('admin.importacoes.index'));
        $resposta->assertSessionHas('sucesso', '1 aplicativo importado com sucesso.');
        $resposta->assertSessionHas('importacao_resultado', []);

        $aplicativo = Aplicativo::where('nome', $nome)->firstOrFail();

        $this->assertSame('Descrição do aplicativo importado.', $aplicativo->descricao);
        $this->assertSame('2.0.1', $aplicativo->versao);
        $this->assertSame('2026-08-01', $aplicativo->data_atualizacao->format('Y-m-d'));
        $this->assertSame(Aplicativo::STATUS_ATIVO, $aplicativo->status);
        $this->assertSame('https://youtube.com/exemplo', $aplicativo->link_youtube);
        $this->assertNull($aplicativo->link_google_drive);
        $this->assertSame($admin->id, $aplicativo->created_by);

        $this->assertSame(
            ['Mobile', 'TV Box'],
            $aplicativo->categorias->pluck('nome')->sort()->values()->all()
        );
        $this->assertSame(
            ['Computador', 'Mobile'],
            $aplicativo->plataformas->pluck('nome')->sort()->values()->all()
        );

        $links = $aplicativo->linksDownload()->with('plataforma')->orderBy('ordem')->get();
        $this->assertCount(2, $links);
        $this->assertSame('Mobile', $links[0]->plataforma->nome);
        $this->assertSame(LinkDownload::METODO_DIRETO, $links[0]->metodo);
        $this->assertSame('https://exemplo.com/app.apk', $links[0]->url);
        $this->assertSame(LinkDownload::STATUS_ATIVO, $links[0]->status);
        $this->assertSame(0, $links[0]->ordem);
        $this->assertSame('Computador', $links[1]->plataforma->nome);
        $this->assertSame(LinkDownload::METODO_NTDOWN, $links[1]->metodo);
        $this->assertSame(1, $links[1]->ordem);
    }

    public function test_importacao_reporta_erros_por_linha_e_nao_importa_linhas_invalidas(): void
    {
        $this->criarFixas();
        $admin = $this->admin();

        $nomeValido = 'App Linha Valida Unico '.uniqid();
        $csv = "nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download\n"
            ."{$nomeValido};Descrição válida.;1.0.0;2026-08-01;ativo;;;Computador;Mobile;\n"
            .';Sem nome para falhar.;1.0.0;2026-08-01;;;;Computador;Mobile;'."\n"
            .'App Categoria Invalida Unico;Descrição.;1.0.0;2026-08-01;;;;Categoria Inexistente;Computador;Mobile'."\n"
            .'App Fora Do Padrao Unico;Descrição.;1.0.0;31/12/2026;;;;Computador;Mobile;';

        $resposta = $this->actingAs($admin)
            ->from(route('admin.importacoes.index'))
            ->post(route('admin.importacoes.importar'), ['arquivo' => $this->uploadCsv($csv)]);

        $resposta->assertSessionHas('sucesso', '1 aplicativo importado com sucesso.');
        $resposta->assertSessionHas('importacao_resultado', function (array $erros): bool {
            return count($erros) === 3
                && isset($erros[3])
                && $erros[3] === 'Informe o nome do aplicativo.'
                && isset($erros[4])
                && $erros[4] === 'Categoria inválida: Categoria Inexistente.'
                && isset($erros[5])
                && $erros[5] === 'Informe uma data de atualização válida (AAAA-MM-DD).';
        });

        $this->assertDatabaseHas('aplicativos', ['nome' => $nomeValido]);
        $this->assertDatabaseMissing('aplicativos', ['nome' => 'App Categoria Invalida Unico']);
        $this->assertDatabaseMissing('aplicativos', ['nome' => 'App Fora Do Padrao Unico']);
    }

    public function test_importacao_rejeita_linha_com_metodo_de_link_invalido(): void
    {
        $this->criarFixas();
        $admin = $this->admin();

        $csv = "nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download\n"
            .'App Link Invalido Unico;Descrição.;1.0.0;2026-08-01;;;;Computador;Computador;"Computador;metodo_invalido;https://exemplo.com/app.apk"';

        $resposta = $this->actingAs($admin)
            ->from(route('admin.importacoes.index'))
            ->post(route('admin.importacoes.importar'), ['arquivo' => $this->uploadCsv($csv)]);

        $resposta->assertSessionHas('importacao_resultado', function (array $erros): bool {
            return isset($erros[2])
                && $erros[2] === 'Método de download inválido no link: metodo_invalido.';
        });

        $this->assertDatabaseMissing('aplicativos', ['nome' => 'App Link Invalido Unico']);
    }

    public function test_importacao_rejeita_arquivo_com_cabecalho_incompativel(): void
    {
        $this->criarFixas();
        $admin = $this->admin();

        $csv = "nome;descricao\nApp Incompleto;Descrição.";

        $resposta = $this->actingAs($admin)
            ->from(route('admin.importacoes.index'))
            ->post(route('admin.importacoes.importar'), ['arquivo' => $this->uploadCsv($csv)]);

        $resposta->assertSessionHas('erro', 'Arquivo inválido.');
        $this->assertDatabaseMissing('aplicativos', ['nome' => 'App Incompleto']);
    }

    public function test_importacao_rejeita_arquivo_de_texto_sem_formato_csv(): void
    {
        $admin = $this->admin();

        $resposta = $this->actingAs($admin)
            ->from(route('admin.importacoes.index'))
            ->post(route('admin.importacoes.importar'), [
                'arquivo' => $this->uploadCsv('conteúdo qualquer sem estrutura de CSV', 'arquivo.txt'),
            ]);

        $resposta->assertSessionHas('erro', 'Arquivo inválido.');
    }

    public function test_importacao_sem_linhas_de_dados_exibe_aviso(): void
    {
        $this->criarFixas();
        $admin = $this->admin();

        $csv = "nome;descricao;versao;data_atualizacao;status;link_youtube;link_google_drive;categorias;plataformas;links_download\n";

        $resposta = $this->actingAs($admin)
            ->from(route('admin.importacoes.index'))
            ->post(route('admin.importacoes.importar'), ['arquivo' => $this->uploadCsv($csv)]);

        $resposta->assertSessionHas('aviso', 'Nenhuma linha de dados foi encontrada no arquivo.');
    }

    public function test_importacao_reimporta_arquivo_exportado_pelo_sistema(): void
    {
        $this->criarFixas();
        $admin = $this->admin();

        $app = Aplicativo::factory()->create(['nome' => 'App Reimportacao Unico '.uniqid()]);
        $categoria = Categoria::where('nome', 'TV Box')->firstOrFail();
        $plataforma = Plataforma::where('nome', 'Mobile')->firstOrFail();
        $app->categorias()->attach($categoria);
        $app->plataformas()->attach($plataforma);

        LinkDownload::factory()->create([
            'aplicativo_id' => $app->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => LinkDownload::METODO_DIRETO,
            'url' => 'https://exemplo.com/app.apk',
            'status' => LinkDownload::STATUS_ATIVO,
            'ordem' => 0,
        ]);

        $conteudo = $this->actingAs($admin)
            ->get(route('admin.aplicativos.exportar'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString($app->nome, $conteudo);

        $resposta = $this->actingAs($admin)
            ->from(route('admin.importacoes.index'))
            ->post(route('admin.importacoes.importar'), ['arquivo' => $this->uploadCsv($conteudo)]);

        $resposta->assertSessionHas('sucesso');
        $resposta->assertSessionHas('importacao_resultado', []);

        $reimportado = Aplicativo::where('nome', $app->nome)->get();
        $this->assertCount(2, $reimportado);

        $novo = $reimportado->firstWhere('id', '!=', $app->id);
        $this->assertNotNull($novo);
        $this->assertSame($app->descricao, $novo->descricao);
        $this->assertSame($app->versao, $novo->versao);
        $this->assertSame($app->data_atualizacao->format('Y-m-d'), $novo->data_atualizacao->format('Y-m-d'));
        $this->assertTrue($novo->categorias()->where('categorias.id', $categoria->id)->exists());
        $this->assertTrue($novo->plataformas()->where('plataformas.id', $plataforma->id)->exists());

        $link = $novo->linksDownload()->first();
        $this->assertNotNull($link);
        $this->assertSame(LinkDownload::METODO_DIRETO, $link->metodo);
        $this->assertSame('https://exemplo.com/app.apk', $link->url);
        $this->assertSame(LinkDownload::STATUS_ATIVO, $link->status);
    }
}
