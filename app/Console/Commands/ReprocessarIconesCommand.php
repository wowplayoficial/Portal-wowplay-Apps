<?php

namespace App\Console\Commands;

use App\Models\ImagemAplicativo;
use App\Models\MetodoDownload;
use App\Models\Plataforma;
use App\Services\ImagemService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ReprocessarIconesCommand extends Command
{
    protected $signature = 'app:reprocessar-icones';
    protected $description = 'Reprocessa e centraliza todos os ícones existentes de aplicativos, plataformas e métodos';

    public function handle(ImagemService $servico): int
    {
        $this->info('Iniciando reprocessamento de ícones...');

        // 1. Ícones de aplicativos
        $imagens = ImagemAplicativo::where('tipo', ImagemAplicativo::TIPO_ICONE)->get();
        foreach ($imagens as $imagem) {
            $this->line("Processando aplicativo imagem: {$imagem->caminho}");
            $servico->padronizarExistente($imagem);
        }

        // 2. Ícones de plataformas
        $plataformas = Plataforma::whereNotNull('icone_caminho')->get();
        foreach ($plataformas as $plataforma) {
            $disco = Storage::disk('local');
            if ($disco->exists($plataforma->icone_caminho)) {
                $this->line("Processando plataforma: {$plataforma->nome}");
                $temp = tempnam(sys_get_temp_dir(), 'plat');
                file_put_contents($temp, $disco->get($plataforma->icone_caminho));
                $conteudo = $servico->redimensionar($temp, ImagemAplicativo::TIPO_ICONE, pathinfo($plataforma->icone_caminho, PATHINFO_EXTENSION));
                $disco->put($plataforma->icone_caminho, $conteudo);
                @unlink($temp);
            }
        }

        // 3. Ícones de métodos
        $metodos = MetodoDownload::whereNotNull('icone_caminho')->get();
        foreach ($metodos as $metodo) {
            $disco = Storage::disk('local');
            if ($disco->exists($metodo->icone_caminho)) {
                $this->line("Processando metodo: {$metodo->nome}");
                $temp = tempnam(sys_get_temp_dir(), 'met');
                file_put_contents($temp, $disco->get($metodo->icone_caminho));
                $conteudo = $servico->redimensionar($temp, ImagemAplicativo::TIPO_ICONE, pathinfo($metodo->icone_caminho, PATHINFO_EXTENSION));
                $disco->put($metodo->icone_caminho, $conteudo);
                @unlink($temp);
            }
        }

        $this->info('Todos os ícones foram reprocessados e centralizados com sucesso!');

        return Command::SUCCESS;
    }
}
