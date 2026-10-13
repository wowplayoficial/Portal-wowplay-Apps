<?php

namespace Tests\Feature\Admin;

use App\Models\Usuario;
use App\Services\BackupService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class BackupTest extends TestCase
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

    public function test_visitante_e_redirecionado_ao_tentar_baixar_ou_restaurar_backup(): void
    {
        $this->get(route('admin.configuracoes.backup.download'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.configuracoes.backup.download-json'))
            ->assertRedirect(route('login'));

        $this->post(route('admin.configuracoes.backup.restaurar'))
            ->assertRedirect(route('login'));
    }

    public function test_usuario_comum_nao_pode_baixar_ou_restaurar_backup(): void
    {
        $usuario = $this->usuarioComum();

        $this->actingAs($usuario)
            ->get(route('admin.configuracoes.backup.download'))
            ->assertForbidden();

        $this->actingAs($usuario)
            ->get(route('admin.configuracoes.backup.download-json'))
            ->assertForbidden();

        $this->actingAs($usuario)
            ->post(route('admin.configuracoes.backup.restaurar'))
            ->assertForbidden();
    }

    public function test_tela_de_configuracoes_exibe_secao_de_backup_completo(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.configuracoes.index'))
            ->assertOk()
            ->assertSee('Backup Completo do Sistema')
            ->assertSee('Baixar Backup Completo (.zip)')
            ->assertSee('Baixar apenas dados relacionais (.json)')
            ->assertSee('Restaurar Backup do Sistema');
    }

    public function test_administrador_baixa_backup_completo_em_formato_zip(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->get(route('admin.configuracoes.backup.download'));

        $response->assertOk();
        $this->assertStringContainsString('application/zip', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.zip', (string) $response->headers->get('Content-Disposition'));
    }

    public function test_administrador_baixa_backup_apenas_de_dados_em_json(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->get(route('admin.configuracoes.backup.download-json'));

        $response->assertOk();
        $this->assertStringContainsString('application/json', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.json', (string) $response->headers->get('Content-Disposition'));
    }

    public function test_restauracao_falha_sem_confirmacao_ou_sem_arquivo(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.configuracoes.backup.restaurar'), [])
            ->assertSessionHasErrors(['arquivo', 'confirmacao']);
    }

    public function test_restauracao_falha_com_tipo_de_arquivo_invalido(): void
    {
        $admin = $this->admin();
        $arquivoTxt = UploadedFile::fake()->create('invalido.txt', 10, 'text/plain');

        $this->actingAs($admin)
            ->post(route('admin.configuracoes.backup.restaurar'), [
                'arquivo' => $arquivoTxt,
                'confirmacao' => '1',
            ])
            ->assertSessionHasErrors(['arquivo']);
    }

    public function test_restauracao_com_json_de_dados_valido_executa_com_sucesso(): void
    {
        $admin = $this->admin();

        $dadosValidos = [
            'formato' => 'hub_apps_backup_completo',
            'versao' => '2.0',
            'tabelas' => [
                'configuracoes' => [
                    [
                        'id' => 9999,
                        'chave' => 'teste_backup_json',
                        'valor' => 'sucesso_restauracao',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ],
            ],
        ];

        $arquivoJson = UploadedFile::fake()->createWithContent(
            'backup-teste.json',
            json_encode($dadosValidos)
        );

        $response = $this->actingAs($admin)
            ->post(route('admin.configuracoes.backup.restaurar'), [
                'arquivo' => $arquivoJson,
                'confirmacao' => '1',
            ]);

        $response->assertRedirect(route('admin.configuracoes.index'))
            ->assertSessionHas('sucesso');
    }

    public function test_restauracao_com_pacote_zip_completo_executa_com_sucesso(): void
    {
        $admin = $this->admin();

        // Cria um zip fake temporário com dados.json e uma imagem simulada
        $tempZip = tempnam(sys_get_temp_dir(), 'test_zip_') . '.zip';
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($tempZip, ZipArchive::CREATE | ZipArchive::OVERWRITE));

        $dados = [
            'formato' => 'hub_apps_backup_completo',
            'versao' => '2.0',
            'tabelas' => [
                'configuracoes' => [
                    [
                        'id' => 9998,
                        'chave' => 'teste_backup_zip',
                        'valor' => 'sucesso_zip',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ],
            ],
        ];

        $zip->addFromString('dados.json', json_encode($dados));
        $zip->addFromString('arquivos/aplicativos/teste_imagem.png', 'fake_image_content');
        $zip->close();

        $uploadedZip = new UploadedFile($tempZip, 'backup-completo.zip', 'application/zip', null, true);

        $response = $this->actingAs($admin)
            ->post(route('admin.configuracoes.backup.restaurar'), [
                'arquivo' => $uploadedZip,
                'confirmacao' => '1',
            ]);

        $response->assertRedirect(route('admin.configuracoes.index'))
            ->assertSessionHas('sucesso');

        if (file_exists($tempZip)) {
            @unlink($tempZip);
        }
    }
}
