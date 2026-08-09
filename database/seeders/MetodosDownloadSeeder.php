<?php

namespace Database\Seeders;

use App\Models\LinkDownload;
use App\Models\MetodoDownload;
use Illuminate\Database\Seeder;

class MetodosDownloadSeeder extends Seeder
{
    /**
     * Métodos de download padrão do sistema. O administrador pode
     * cadastrar métodos personalizados além destes.
     */
    public function run(): void
    {
        $metodos = [
            ['nome' => 'AFTV News Downloader', 'valor' => LinkDownload::METODO_AFTV_NEWS, 'ordem' => 0],
            ['nome' => 'NTDOWN', 'valor' => LinkDownload::METODO_NTDOWN, 'ordem' => 1],
            ['nome' => 'Download direto', 'valor' => LinkDownload::METODO_DIRETO, 'ordem' => 2],
        ];

        foreach ($metodos as $dados) {
            MetodoDownload::firstOrCreate(
                ['valor' => $dados['valor']],
                $dados
            );
        }
    }
}
