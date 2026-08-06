<?php

namespace App\Console\Commands;

use App\Models\ImagemAplicativo;
use App\Services\ImagemService;
use Illuminate\Console\Command;

/**
 * Regrava todas as imagens de aplicativos no padrão de dimensões do tipo
 * (ícone 320x320; capa e galeria 1024x576), para padronizar imagens enviadas
 * antes da validação de dimensões.
 */
class PadronizarImagens extends Command
{
    protected $signature = 'imagens:padronizar';

    protected $description = 'Regrava as imagens dos aplicativos no padrão de dimensões do tipo';

    public function handle(ImagemService $imagens): int
    {
        $imagensDoBanco = ImagemAplicativo::all();

        $this->withProgressBar($imagensDoBanco, function (ImagemAplicativo $imagem) use ($imagens) {
            $imagens->padronizarExistente($imagem);
        });

        $this->newLine();
        $this->info('Imagens processadas: '.$imagensDoBanco->count().'.');

        return self::SUCCESS;
    }
}
