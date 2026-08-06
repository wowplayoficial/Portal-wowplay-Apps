<?php

namespace Tests\Feature;

use App\Models\Aplicativo;
use App\Models\Categoria;
use App\Models\Configuracao;
use App\Models\Download;
use App\Models\ImagemAplicativo;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Models\RelatoProblema;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PersistenciaTest extends TestCase
{
    use DatabaseTransactions;

    public function test_models_resolvem_relacionamentos_do_fsd(): void
    {
        $admin = Usuario::factory()->administrador()->create();

        $sufixo = uniqid();
        $categoria = Categoria::create(['nome' => 'Categoria '.$sufixo, 'slug' => 'categoria-'.$sufixo]);
        $plataforma = Plataforma::create(['nome' => 'Plataforma '.$sufixo, 'slug' => 'plataforma-'.$sufixo]);

        $aplicativo = Aplicativo::create([
            'nome' => 'App Teste',
            'descricao' => 'Descrição',
            'versao' => '1.0.0',
            'desenvolvedor' => 'Dev',
            'data_atualizacao' => now()->toDateString(),
            'status' => Aplicativo::STATUS_ATIVO,
            'created_by' => $admin->id,
        ]);

        $aplicativo->categorias()->attach($categoria->id);
        $aplicativo->plataformas()->attach($plataforma->id);

        LinkDownload::create([
            'aplicativo_id' => $aplicativo->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => LinkDownload::METODO_DIRETO,
            'url' => 'https://exemplo.com/app.apk',
            'status' => LinkDownload::STATUS_ATIVO,
            'ordem' => 1,
            'created_by' => $admin->id,
        ]);

        ImagemAplicativo::create([
            'aplicativo_id' => $aplicativo->id,
            'tipo' => ImagemAplicativo::TIPO_ICONE,
            'caminho' => 'aplicativos/1/icone.png',
            'ordem' => 1,
            'created_by' => $admin->id,
        ]);

        Download::create([
            'usuario_id' => $admin->id,
            'aplicativo_id' => $aplicativo->id,
            'plataforma_id' => $plataforma->id,
            'metodo' => Download::METODO_DIRETO,
            'realizado_em' => now(),
        ]);

        RelatoProblema::create([
            'aplicativo_id' => $aplicativo->id,
            'usuario_id' => $admin->id,
            'descricao' => 'Problema',
            'status' => RelatoProblema::STATUS_ABERTO,
            'created_by' => $admin->id,
        ]);

        Configuracao::create([
            'chave' => Configuracao::CHAVE_NOME_SISTEMA.'_'.$sufixo,
            'valor' => 'HUB de Aplicativos',
            'created_by' => $admin->id,
        ]);

        $carregado = Aplicativo::with([
            'categorias',
            'plataformas',
            'linksDownload',
            'imagens',
            'downloads',
            'relatosProblemas',
        ])->find($aplicativo->id);

        $this->assertCount(1, $carregado->categorias);
        $this->assertCount(1, $carregado->plataformas);
        $this->assertCount(1, $carregado->linksDownload);
        $this->assertCount(1, $carregado->imagens);
        $this->assertCount(1, $carregado->downloads);
        $this->assertCount(1, $carregado->relatosProblemas);
    }

    public function test_aplicativo_escopo_ativo(): void
    {
        $ativo = Aplicativo::create([
            'nome' => 'Ativo',
            'descricao' => 'Descrição',
            'versao' => '1.0.0',
            'desenvolvedor' => 'Dev',
            'data_atualizacao' => now()->toDateString(),
            'status' => Aplicativo::STATUS_ATIVO,
        ]);

        $inativo = Aplicativo::create([
            'nome' => 'Inativo',
            'descricao' => 'Descrição',
            'versao' => '1.0.0',
            'desenvolvedor' => 'Dev',
            'data_atualizacao' => now()->toDateString(),
            'status' => Aplicativo::STATUS_INATIVO,
        ]);

        $this->assertTrue(Aplicativo::ativo()->whereKey($ativo->id)->exists());
        $this->assertFalse(Aplicativo::ativo()->whereKey($inativo->id)->exists());
    }

    public function test_tipos_de_relacionamento_dos_models(): void
    {
        $this->assertInstanceOf(BelongsToMany::class, (new Aplicativo)->categorias());
        $this->assertInstanceOf(BelongsToMany::class, (new Aplicativo)->plataformas());
        $this->assertInstanceOf(HasMany::class, (new Aplicativo)->linksDownload());
        $this->assertInstanceOf(HasMany::class, (new Aplicativo)->imagens());
        $this->assertInstanceOf(HasMany::class, (new Aplicativo)->downloads());
        $this->assertInstanceOf(HasMany::class, (new Aplicativo)->relatosProblemas());
        $this->assertInstanceOf(HasMany::class, (new Usuario)->downloads());
        $this->assertInstanceOf(HasMany::class, (new Usuario)->relatosProblemas());
        $this->assertInstanceOf(BelongsTo::class, (new LinkDownload)->aplicativo());
        $this->assertInstanceOf(BelongsTo::class, (new LinkDownload)->plataforma());
        $this->assertInstanceOf(BelongsTo::class, (new ImagemAplicativo)->aplicativo());
        $this->assertInstanceOf(BelongsTo::class, (new Download)->aplicativo());
        $this->assertInstanceOf(BelongsTo::class, (new Download)->usuario());
        $this->assertInstanceOf(BelongsTo::class, (new Download)->plataforma());
        $this->assertInstanceOf(BelongsTo::class, (new RelatoProblema)->aplicativo());
        $this->assertInstanceOf(BelongsTo::class, (new RelatoProblema)->usuario());
    }

    public function test_soft_delete_oculta_registros(): void
    {
        $sufixo = uniqid();
        $categoria = Categoria::create(['nome' => 'Categoria Soft '.$sufixo, 'slug' => 'categoria-soft-'.$sufixo]);
        $categoria->delete();

        $this->assertNull(Categoria::find($categoria->id));
        $this->assertNotNull(Categoria::withTrashed()->find($categoria->id));
    }
}
