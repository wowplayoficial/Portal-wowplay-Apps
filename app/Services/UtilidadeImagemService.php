<?php

namespace App\Services;

use App\Models\ImagemAplicativo;
use App\Models\Utilidade;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serviço de gerenciamento de imagens/logos para utilidades.
 *
 * As imagens são armazenadas no storage protegido (storage/app/private/utilidades),
 * redimensionadas proporcionalmente (fit/contain ou cover 320x320) via ImagemService
 * e servidas exclusivamente por controller autenticado.
 */
class UtilidadeImagemService
{
    public const DISCO = 'local';
    public const PASTA = 'utilidades';

    public function __construct(private readonly ImagemService $imagens)
    {
    }

    /**
     * Salva ou substitui a imagem da utilidade e remove a anterior se existir.
     */
    public function salvarImagem(Utilidade $utilidade, UploadedFile $arquivo): string
    {
        $caminho = self::PASTA . '/' . $arquivo->hashName();
        $conteudo = $this->imagens->redimensionar(
            $arquivo->getRealPath(),
            ImagemAplicativo::TIPO_ICONE,
            $arquivo->getClientOriginalExtension()
        );

        Storage::disk(self::DISCO)->put($caminho, $conteudo);

        $anterior = $utilidade->imagem_caminho;

        $utilidade->forceFill([
            'imagem_caminho' => $caminho,
            'updated_by' => Auth::id(),
        ])->save();

        if ($anterior !== null && $anterior !== $caminho && Storage::disk(self::DISCO)->exists($anterior)) {
            Storage::disk(self::DISCO)->delete($anterior);
        }

        return $caminho;
    }

    /**
     * Remove a imagem da utilidade (arquivo físico e registro).
     */
    public function removerImagem(Utilidade $utilidade): void
    {
        $anterior = $utilidade->imagem_caminho;

        if ($anterior === null) {
            return;
        }

        $utilidade->forceFill([
            'imagem_caminho' => null,
            'updated_by' => Auth::id(),
        ])->save();

        if (Storage::disk(self::DISCO)->exists($anterior)) {
            Storage::disk(self::DISCO)->delete($anterior);
        }
    }

    /**
     * Serve a imagem da utilidade com controle de cache e Content-Type correto.
     */
    public function exibirImagem(Utilidade $utilidade): Response
    {
        $disco = Storage::disk(self::DISCO);

        if ($utilidade->imagem_caminho === null || !$disco->exists($utilidade->imagem_caminho)) {
            abort(404, 'Imagem não encontrada.');
        }

        return response(
            $disco->get($utilidade->imagem_caminho),
            200,
            [
                'Content-Type' => $disco->mimeType($utilidade->imagem_caminho) ?: 'application/octet-stream',
                'Cache-Control' => 'private, max-age=86400',
            ]
        );
    }
}
