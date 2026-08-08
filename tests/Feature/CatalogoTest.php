<?php

namespace Tests\Feature;

use App\Models\Aplicativo;
use App\Models\Categoria;
use App\Models\Download;
use App\Models\Plataforma;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CatalogoTest extends TestCase
{
    use DatabaseTransactions;

    private function usuario(): Usuario
    {
        return Usuario::factory()->create();
    }

    public function test_visitante_e_redirecionado_para_login(): void
    {
        $this->get(route('home'))->assertRedirect(route('login'));
        $this->get('/aplicativos/1')->assertRedirect(route('login'));
    }

    public function test_usuario_autenticado_acessa_home_do_catalogo(): void
    {
        $this->actingAs($this->usuario())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Catálogo')
            ->assertSee('Mais baixados');
    }

    public function test_home_mostra_apenas_aplicativos_ativos(): void
    {
        $categoria = Categoria::factory()->create();

        $ativo = Aplicativo::factory()->create(['nome' => 'App Ativo Unico '.uniqid()]);
        $ativo->categorias()->attach($categoria->id);

        $inativo = Aplicativo::factory()->inativo()->create(['nome' => 'App Inativo Unico '.uniqid()]);
        $inativo->categorias()->attach($categoria->id);

        $this->actingAs($this->usuario())
            ->get(route('home'))
            ->assertOk()
            ->assertSee($ativo->nome)
            ->assertDontSee($inativo->nome);
    }

    public function test_busca_por_nome_filtra_resultados(): void
    {
        $this->actingAs($this->usuario());

        $alvo = Aplicativo::factory()->create(['nome' => 'Unico App Buscado '.uniqid()]);
        $outro = Aplicativo::factory()->create(['nome' => 'Outro App Irrelevante '.uniqid()]);

        $this->get(route('home', ['busca' => 'Unico App Buscado']))
            ->assertOk()
            ->assertSee($alvo->nome)
            ->assertDontSee($outro->nome);
    }

    public function test_busca_sem_resultado_mostra_estado_vazio(): void
    {
        $this->actingAs($this->usuario())
            ->get(route('home', ['busca' => 'nao-existe-xyz-123']))
            ->assertOk()
            ->assertSee('Nenhum aplicativo encontrado.');
    }

    public function test_ordenacao_alfabetica_exibe_nomes_em_ordem(): void
    {
        Aplicativo::factory()->create(['nome' => 'Zeta App Alfa']);
        Aplicativo::factory()->create(['nome' => 'Alpha App Alfa']);

        $this->actingAs($this->usuario())
            ->get(route('home', ['ordenacao' => 'alfa']))
            ->assertOk()
            ->assertSeeInOrder(['Alpha App Alfa', 'Zeta App Alfa']);
    }

    public function test_ordenacao_ranking_exibe_mais_baixados_primeiro(): void
    {
        $usuario = $this->usuario();
        $plataforma = Plataforma::factory()->create();

        $maisBaixado = Aplicativo::factory()->create(['nome' => 'Top Baixado Unico '.uniqid()]);
        $menosBaixado = Aplicativo::factory()->create(['nome' => 'Menos Baixado Unico '.uniqid()]);

        Download::create([
            'usuario_id' => $usuario->id,
            'aplicativo_id' => $maisBaixado->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => Download::METODO_DIRETO,
            'realizado_em' => now(),
        ]);
        Download::create([
            'usuario_id' => $usuario->id,
            'aplicativo_id' => $maisBaixado->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => Download::METODO_DIRETO,
            'realizado_em' => now(),
        ]);
        Download::create([
            'usuario_id' => $usuario->id,
            'aplicativo_id' => $menosBaixado->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => Download::METODO_DIRETO,
            'realizado_em' => now(),
        ]);

        $this->actingAs($usuario)
            ->get(route('home', ['ordenacao' => 'ranking']))
            ->assertOk()
            ->assertSeeInOrder([$maisBaixado->nome, $menosBaixado->nome]);
    }

    public function test_home_nao_filtrada_exibe_ranking_e_todos_os_aplicativos(): void
    {
        $categoria = Categoria::factory()->create();
        $app = Aplicativo::factory()->create(['nome' => 'App Categoria Unica '.uniqid()]);
        $app->categorias()->attach($categoria->id);

        $this->actingAs($this->usuario())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Mais baixados')
            ->assertSee('Todos os aplicativos')
            ->assertSee($app->nome);
    }

    public function test_detalhe_exibe_informacoes_do_aplicativo(): void
    {
        $categoria = Categoria::factory()->create();
        $plataforma = Plataforma::factory()->create();

        $app = Aplicativo::factory()->create([
            'nome' => 'App Detalhe Unico '.uniqid(),
            'descricao' => "Descrição **com negrito** e lista:\n- item 1\n- item 2",
            'versao' => '9.9.9',
            'link_youtube' => 'https://www.youtube.com/watch?v=abc123',
            'link_google_drive' => 'https://drive.google.com/file/d/xyz',
        ]);
        $app->categorias()->attach($categoria->id);
        $app->plataformas()->attach($plataforma->id);

        $this->actingAs($this->usuario())
            ->get(route('catalogo.detalhe', $app))
            ->assertOk()
            ->assertSee($app->nome)
            ->assertSee('9.9.9')
            ->assertSee($categoria->nome)
            ->assertSee($plataforma->nome)
            ->assertSee('YouTube')
            ->assertSee('Google Drive');
    }

    public function test_detalhe_renderiza_descricao_com_markdown_leve(): void
    {
        $app = Aplicativo::factory()->create([
            'descricao' => "Título **em negrito** e *itálico*.\n\n- primeiro item\n- segundo item",
        ]);

        $this->actingAs($this->usuario())
            ->get(route('catalogo.detalhe', $app))
            ->assertOk()
            ->assertSee('<strong>em negrito</strong>', false)
            ->assertSee('<em>itálico</em>', false)
            ->assertSee('<li>primeiro item</li>', false);
    }

    public function test_card_do_catalogo_usa_formato_de_icone_padrao(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');

        $imagem = imagecreatetruecolor(400, 200);
        imagefill($imagem, 0, 0, imagecolorallocate($imagem, 255, 0, 0));
        ob_start();
        imagepng($imagem);
        $binario = (string) ob_get_clean();
        imagedestroy($imagem);

        \Illuminate\Support\Facades\Storage::disk('local')->put('teste-icone.png', $binario);

        $app = Aplicativo::factory()->create(['nome' => 'App Card Formato Unico '.uniqid()]);
        $app->imagens()->create([
            'tipo' => 'icone',
            'caminho' => 'teste-icone.png',
            'ordem' => 1,
        ]);

        $this->actingAs($this->usuario())
            ->get(route('home'))
            ->assertOk()
            ->assertSee($app->nome)
            ->assertSee('app-card-link', false)
            ->assertSee('app-card-icone', false);
    }

    public function test_detalhe_exibe_stepper_e_escolha_de_plataforma(): void
    {
        $plataforma = Plataforma::factory()->create();
        $app = Aplicativo::factory()->create(['nome' => 'App Stepper Unico '.uniqid()]);
        $app->plataformas()->attach($plataforma->id);

        $this->actingAs($this->usuario())
            ->get(route('catalogo.detalhe', $app))
            ->assertOk()
            ->assertSee('Aplicativo')
            ->assertSee('Plataforma')
            ->assertSee('Método')
            ->assertSee('Escolha a plataforma');
    }

    public function test_detalhe_de_aplicativo_inativo_retorna_404(): void
    {        $inativo = Aplicativo::factory()->inativo()->create();

        $this->actingAs($this->usuario())
            ->get(route('catalogo.detalhe', $inativo))
            ->assertNotFound();
    }

    public function test_detalhe_de_aplicativo_inexistente_retorna_404(): void
    {
        $this->actingAs($this->usuario())
            ->get('/aplicativos/999999999')
            ->assertNotFound();
    }
}
