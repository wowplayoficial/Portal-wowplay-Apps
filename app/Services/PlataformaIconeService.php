<?php

namespace App\Services;

use App\Models\ImagemAplicativo;
use App\Models\Plataforma;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serviço do ícone das plataformas (FSD seção 11).
 *
 * O ícone é opcional e gravado no storage protegido (storage/app/private),
 * redimensionado para o padrão 320x320 (mesma regra do ícone dos aplicativos)
 * e servido via controller, sem exposição direta da pasta de storage.
 */
class PlataformaIconeService
{
    /**
     * Disco local protegido (storage/app/private), mesmo padrão das imagens.
     */
    public const DISCO = 'local';

    /**
     * Pasta dos ícones no storage protegido.
     */
    public const PASTA = 'plataformas';

    public function __construct(private readonly ImagemService $imagens)
    {
    }

    /**
     * Grava (ou substitui) o ícone da plataforma, redimensionado para o
     * padrão, remove o ícone anterior e atualiza o registro com auditoria.
     */
    public function salvarIcone(Plataforma $plataforma, UploadedFile $arquivo): string
    {
        $caminho = self::PASTA.'/'.$arquivo->hashName();
        $conteudo = $this->imagens->redimensionar(
            $arquivo->getRealPath(),
            ImagemAplicativo::TIPO_ICONE,
            $arquivo->getClientOriginalExtension()
        );

        Storage::disk(self::DISCO)->put($caminho, $conteudo);

        $anterior = $plataforma->icone_caminho;

        $plataforma->forceFill([
            'icone_caminho' => $caminho,
            'updated_by' => Auth::id(),
        ])->save();

        if ($anterior !== null && $anterior !== $caminho && Storage::disk(self::DISCO)->exists($anterior)) {
            Storage::disk(self::DISCO)->delete($anterior);
        }

        return $caminho;
    }

    /**
     * Remove o ícone da plataforma (arquivo do storage) e zera o registro.
     */
    public function removerIcone(Plataforma $plataforma): void
    {
        $anterior = $plataforma->icone_caminho;

        if ($anterior === null) {
            return;
        }

        $plataforma->forceFill([
            'icone_caminho' => null,
            'updated_by' => Auth::id(),
        ])->save();

        if (Storage::disk(self::DISCO)->exists($anterior)) {
            Storage::disk(self::DISCO)->delete($anterior);
        }
    }

    /**
     * Exibe o ícone da plataforma servido pelo controller. Retorna 404
     * quando não houver ícone cadastrado ou o arquivo não existir.
     */
    public function exibirIcone(Plataforma $plataforma): Response
    {
        $disco = Storage::disk(self::DISCO);

        if ($plataforma->icone_caminho === null || ! $disco->exists($plataforma->icone_caminho)) {
            abort(404, 'Ícone não encontrado.');
        }

        return response(
            $disco->get($plataforma->icone_caminho),
            200,
            ['Content-Type' => $disco->mimeType($plataforma->icone_caminho) ?: 'application/octet-stream']
        );
    }

    /**
     * Retorna a URL pública do ícone quando cadastrado; caso contrário, null.
     */
    public function urlIcone(Plataforma $plataforma): ?string
    {
        if ($plataforma->icone_caminho === null) {
            return null;
        }

        return route('plataformas.icone', $plataforma);
    }
}
