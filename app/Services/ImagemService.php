<?php

namespace App\Services;

use App\Models\Aplicativo;
use App\Models\ImagemAplicativo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serviço de imagens dos aplicativos (FSD seção 21).
 *
 * O arquivo é gravado no storage protegido (fora da pasta pública) e o
 * acesso é feito somente via controller, sem exposição direta por URL.
 */
class ImagemService
{
    /**
     * Disco local protegido (storage/app/private).
     */
    public const DISCO = 'local';

    /**
     * Grava o arquivo no storage protegido e registra a imagem do aplicativo.
     */
    public function salvar(
        Aplicativo $aplicativo,
        UploadedFile $arquivo,
        string $tipo,
        int $ordem = 0
    ): ImagemAplicativo {
        $caminho = $arquivo->store('aplicativos/'.$aplicativo->id, self::DISCO);

        return ImagemAplicativo::create([
            'aplicativo_id' => $aplicativo->id,
            'tipo' => $tipo,
            'caminho' => $caminho,
            'ordem' => $ordem,
        ]);
    }

    /**
     * Exibe a imagem servida pelo controller. Retorna 404 quando o arquivo
     * não existe no storage (registro órfão não quebra a exibição).
     */
    public function exibir(ImagemAplicativo $imagem): Response
    {
        $disco = Storage::disk(self::DISCO);

        if (! $disco->exists($imagem->caminho)) {
            abort(404, 'Imagem não encontrada.');
        }

        return response(
            $disco->get($imagem->caminho),
            200,
            ['Content-Type' => $disco->mimeType($imagem->caminho) ?: 'application/octet-stream']
        );
    }
}
