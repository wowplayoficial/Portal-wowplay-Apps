<?php

namespace Tests\Feature\Admin;

use App\Models\Aplicativo;
use App\Models\Categoria;
use App\Models\ImagemAplicativo;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AplicativoCrudTest extends TestCase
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
        $this->get(route('admin.aplicativos.index'))->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_acessa_rotas_de_aplicativos(): void
    {
        $this->actingAs($this->usuarioComum())
            ->get(route('admin.aplicativos.index'))
            ->assertForbidden();
    }

    public function test_administrador_acessa_lista_de_aplicativos(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.aplicativos.index'))
            ->assertOk()
            ->assertSee('Novo aplicativo');
    }

    public function test_filtro_de_busca_retorna_aplicativo_correspondente(): void
    {
        $this->actingAs($this->admin());

        Aplicativo::factory()->create(['nome' => 'App Unico Teste '.uniqid()]);

        $this->get(route('admin.aplicativos.index', ['busca' => 'App Unico Teste']))
            ->assertOk()
            ->assertSee('App Unico Teste');
    }

    public function test_busca_sem_resultado_mostra_estado_vazio(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.aplicativos.index', ['busca' => 'nao-existe-xyz-123']))
            ->assertOk()
            ->assertSee('Nenhum aplicativo encontrado');
    }

    public function test_administrador_cadastra_aplicativo_com_categorias_e_plataformas(): void
    {
        $categoria = Categoria::factory()->create();
        $plataforma = Plataforma::factory()->create();
        $admin = $this->admin();
        $nome = 'Meu Aplicativo '.uniqid();

        $resposta = $this->actingAs($admin)
            ->post(route('admin.aplicativos.store'), [
                'nome' => $nome,
                'descricao' => '**Descrição** com Markdown leve.',
                'versao' => '2.1.0',
                'desenvolvedor' => 'Dev Teste',
                'data_atualizacao' => '2026-08-01',
                'tamanho_arquivo' => '120 MB',
                'observacoes' => 'Nenhuma',
                'status' => 'ativo',
                'categorias' => [$categoria->id],
                'plataformas' => [$plataforma->id],
            ]);

        $resposta->assertRedirect(route('admin.aplicativos.index'));
        $resposta->assertSessionHas('sucesso');

        $aplicativo = Aplicativo::where('nome', $nome)->first();
        $this->assertNotNull($aplicativo);
        $this->assertSame($admin->id, $aplicativo->created_by);
        $this->assertTrue($aplicativo->categorias->contains($categoria->id));
        $this->assertTrue($aplicativo->plataformas->contains($plataforma->id));
    }

    public function test_cadastro_exige_categoria_e_plataforma(): void
    {
        $this->actingAs($this->admin())
            ->from(route('admin.aplicativos.create'))
            ->post(route('admin.aplicativos.store'), [
                'nome' => 'Sem Vinculos '.uniqid(),
                'descricao' => 'Descrição',
                'versao' => '1.0',
                'desenvolvedor' => 'Dev',
                'data_atualizacao' => '2026-08-01',
                'status' => 'ativo',
                'categorias' => [],
                'plataformas' => [],
            ])
            ->assertSessionHasErrors(['categorias', 'plataformas']);
    }

    public function test_cadastro_rejeita_url_invalida(): void
    {
        $categoria = Categoria::factory()->create();
        $plataforma = Plataforma::factory()->create();

        $this->actingAs($this->admin())
            ->from(route('admin.aplicativos.create'))
            ->post(route('admin.aplicativos.store'), [
                'nome' => 'URL Invalida '.uniqid(),
                'descricao' => 'Descrição',
                'versao' => '1.0',
                'desenvolvedor' => 'Dev',
                'data_atualizacao' => '2026-08-01',
                'status' => 'ativo',
                'link_youtube' => 'nao-e-uma-url',
                'categorias' => [$categoria->id],
                'plataformas' => [$plataforma->id],
            ])
            ->assertSessionHasErrors(['link_youtube']);
    }

    public function test_administrador_edita_aplicativo(): void
    {
        $categoria = Categoria::factory()->create();
        $plataforma = Plataforma::factory()->create();
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.aplicativos.edit', $aplicativo))
            ->put(route('admin.aplicativos.update', $aplicativo), [
                'nome' => 'Nome Atualizado',
                'descricao' => 'Descrição atualizada',
                'versao' => '3.0.0',
                'desenvolvedor' => 'Dev Atualizado',
                'data_atualizacao' => '2026-08-02',
                'status' => 'ativo',
                'categorias' => [$categoria->id],
                'plataformas' => [$plataforma->id],
            ])
            ->assertRedirect(route('admin.aplicativos.index'));

        $aplicativo->refresh();
        $this->assertSame('Nome Atualizado', $aplicativo->nome);
        $this->assertSame($admin->id, $aplicativo->updated_by);
        $this->assertTrue($aplicativo->categorias->contains($categoria->id));
        $this->assertTrue($aplicativo->plataformas->contains($plataforma->id));
    }

    public function test_administrador_altera_status_do_aplicativo(): void
    {
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.aplicativos.index'))
            ->patch(route('admin.aplicativos.status', $aplicativo), ['status' => 'inativo'])
            ->assertSessionHas('sucesso');

        $this->assertSame('inativo', $aplicativo->refresh()->status);

        $this->patch(route('admin.aplicativos.status', $aplicativo), ['status' => 'ativo'])
            ->assertSessionHas('sucesso');

        $this->assertSame('ativo', $aplicativo->refresh()->status);
    }

    public function test_exclusao_de_aplicativo_aplica_soft_delete(): void
    {
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.aplicativos.destroy', $aplicativo))
            ->assertRedirect(route('admin.aplicativos.index'))
            ->assertSessionHas('sucesso');

        $this->assertNull(Aplicativo::find($aplicativo->id));
        $this->assertNotNull(Aplicativo::withTrashed()->find($aplicativo->id));
    }

    public function test_administrador_acessa_pagina_de_links_do_aplicativo(): void
    {
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.aplicativos.links', $aplicativo))
            ->assertOk()
            ->assertSee('Novo link');
    }

    public function test_administrador_acessa_pagina_de_imagens_do_aplicativo(): void
    {
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.aplicativos.imagens', $aplicativo))
            ->assertOk()
            ->assertSee('Enviar imagem');
    }

    public function test_administrador_cadastra_link_de_download(): void
    {
        $admin = $this->admin();
        $plataforma = Plataforma::factory()->create();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.aplicativos.links.store', $aplicativo), [
                'plataforma_id' => $plataforma->id,
                'metodo' => LinkDownload::METODO_DIRETO,
                'url' => 'https://exemplo.com/app.apk',
                'status' => 'ativo',
                'ordem' => 1,
            ])
            ->assertRedirect(route('admin.aplicativos.links', $aplicativo))
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('links_download', [
            'aplicativo_id' => $aplicativo->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => 'direto',
            'url' => 'https://exemplo.com/app.apk',
        ]);
    }

    public function test_link_rejeita_metodo_invalido(): void
    {
        $admin = $this->admin();
        $plataforma = Plataforma::factory()->create();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.aplicativos.links', $aplicativo))
            ->post(route('admin.aplicativos.links.store', $aplicativo), [
                'plataforma_id' => $plataforma->id,
                'metodo' => 'metodo-inexistente',
                'url' => 'https://exemplo.com/app.apk',
                'status' => 'ativo',
            ])
            ->assertSessionHasErrors(['metodo']);
    }

    public function test_administrador_exclui_link_aplica_soft_delete(): void
    {
        $admin = $this->admin();
        $link = LinkDownload::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.links.destroy', $link))
            ->assertRedirect(route('admin.aplicativos.links', $link->aplicativo_id));

        $this->assertNull(LinkDownload::find($link->id));
        $this->assertNotNull(LinkDownload::withTrashed()->find($link->id));
    }

    public function test_administrador_envia_imagem_valida(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.aplicativos.imagens.store', $aplicativo), [
                'tipo' => ImagemAplicativo::TIPO_ICONE,
                'ordem' => 0,
                'imagem' => UploadedFile::fake()->image('icone.png', 120, 120),
            ])
            ->assertRedirect(route('admin.aplicativos.imagens', $aplicativo))
            ->assertSessionHas('sucesso');

        $imagem = ImagemAplicativo::where('aplicativo_id', $aplicativo->id)->first();
        $this->assertNotNull($imagem);
        $this->assertSame(ImagemAplicativo::TIPO_ICONE, $imagem->tipo);
        $this->assertSame($admin->id, $imagem->created_by);
        Storage::disk('local')->assertExists($imagem->caminho);
    }

    public function test_upload_mantem_capa_original_sem_redimensionar(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.aplicativos.imagens.store', $aplicativo), [
                'tipo' => ImagemAplicativo::TIPO_CAPA,
                'ordem' => 0,
                'imagem' => UploadedFile::fake()->image('capa.png', 2000, 1000),
            ])
            ->assertSessionHasNoErrors();

        $imagem = ImagemAplicativo::where('aplicativo_id', $aplicativo->id)->first();
        $this->assertNotNull($imagem);

        $conteudo = Storage::disk('local')->get($imagem->caminho);
        $dimensoes = getimagesizefromstring($conteudo);
        $this->assertNotFalse($dimensoes);
        $this->assertSame([2000, 1000], [$dimensoes[0], $dimensoes[1]]);
    }

    public function test_upload_redimensiona_icone_para_padrao_320x320(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.aplicativos.imagens.store', $aplicativo), [
                'tipo' => ImagemAplicativo::TIPO_ICONE,
                'ordem' => 0,
                'imagem' => UploadedFile::fake()->image('icone.png', 1000, 700),
            ])
            ->assertSessionHasNoErrors();

        $imagem = ImagemAplicativo::where('aplicativo_id', $aplicativo->id)->first();
        $this->assertNotNull($imagem);

        $conteudo = Storage::disk('local')->get($imagem->caminho);
        $dimensoes = getimagesizefromstring($conteudo);
        $this->assertNotFalse($dimensoes);
        $this->assertSame([320, 320], [$dimensoes[0], $dimensoes[1]]);
    }

    public function test_upload_converte_imagem_menor_para_o_padrao_do_tipo(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.aplicativos.imagens.store', $aplicativo), [
                'tipo' => ImagemAplicativo::TIPO_ICONE,
                'ordem' => 0,
                'imagem' => UploadedFile::fake()->image('icone.png', 200, 200),
            ])
            ->assertSessionHasNoErrors();

        $imagem = ImagemAplicativo::where('aplicativo_id', $aplicativo->id)->first();
        $this->assertNotNull($imagem);

        $conteudo = Storage::disk('local')->get($imagem->caminho);
        $dimensoes = getimagesizefromstring($conteudo);
        $this->assertNotFalse($dimensoes);
        $this->assertSame([320, 320], [$dimensoes[0], $dimensoes[1]]);
    }

    public function test_upload_rejeita_tipo_de_arquivo_invalido(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.aplicativos.imagens', $aplicativo))
            ->post(route('admin.aplicativos.imagens.store', $aplicativo), [
                'tipo' => ImagemAplicativo::TIPO_ICONE,
                'imagem' => UploadedFile::fake()->create('arquivo.txt', 100),
            ])
            ->assertSessionHasErrors(['imagem']);

        $this->assertSame(0, ImagemAplicativo::where('aplicativo_id', $aplicativo->id)->count());
    }

    public function test_upload_rejeita_arquivo_acima_do_limite(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.aplicativos.imagens', $aplicativo))
            ->post(route('admin.aplicativos.imagens.store', $aplicativo), [
                'tipo' => ImagemAplicativo::TIPO_CAPA,
                'imagem' => UploadedFile::fake()->image('capa.png', 2000, 2000)->size(6000),
            ])
            ->assertSessionHasErrors(['imagem']);

        $this->assertSame(0, ImagemAplicativo::where('aplicativo_id', $aplicativo->id)->count());
    }

    public function test_remocao_de_imagem_aplica_soft_delete(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $imagem = ImagemAplicativo::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.imagens.destroy', $imagem))
            ->assertRedirect(route('admin.aplicativos.imagens', $imagem->aplicativo_id));

        $this->assertNull(ImagemAplicativo::find($imagem->id));
        $this->assertNotNull(ImagemAplicativo::withTrashed()->find($imagem->id));
    }

    public function test_exibicao_de_imagem_retorna_o_arquivo(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $caminho = 'aplicativos/imagem-teste.png';
        Storage::disk('local')->put($caminho, 'conteudo-png-fake');

        $imagem = ImagemAplicativo::create([
            'aplicativo_id' => $aplicativo->id,
            'tipo' => ImagemAplicativo::TIPO_CAPA,
            'caminho' => $caminho,
            'ordem' => 0,
        ]);

        $this->actingAs($admin)
            ->get(route('imagens.exibir', $imagem))
            ->assertOk()
            ->assertSee('conteudo-png-fake', false);
    }

    public function test_exibicao_de_imagem_ausente_retorna_404(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $aplicativo = Aplicativo::factory()->create();

        $imagem = ImagemAplicativo::create([
            'aplicativo_id' => $aplicativo->id,
            'tipo' => ImagemAplicativo::TIPO_ICONE,
            'caminho' => 'aplicativos/inexistente.png',
            'ordem' => 0,
        ]);

        $this->actingAs($admin)
            ->get(route('imagens.exibir', $imagem))
            ->assertNotFound();
    }
}
