<?php

namespace App\Services;

use App\Models\ImagemAplicativo;
use App\Models\MetodoDownload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serviço do ícone dos métodos de download (mesmo padrão das plataformas).
 *
 * O ícone é opcional e gravado no storage protegido (storage/app/private),
 * redimensionado para o padrão 320x320 e servido via controller, sem
 * exposição direta da pasta de storage.
 */
class MetodoDownloadIconeService
{
    /**
     * Disco local protegido (storage/app/private).
     */
    public const DISCO = 'local';

    /**
     * Pasta dos ícones dos métodos no storage protegido.
     */
    public const PASTA = 'metodos';

    public function __construct(private readonly ImagemService $imagens)
    {
    }

    /**
     * Grava (ou substitui) o ícone do método, redimensionado para o padrão,
     * remove o ícone anterior e atualiza o registro com auditoria.
     */
    public function salvarIcone(MetodoDownload $metodo, UploadedFile $arquivo): string
    {
        $caminho = self::PASTA.'/'.$arquivo->hashName();
        $conteudo = $this->imagens->redimensionar(
            $arquivo->getRealPath(),
            ImagemAplicativo::TIPO_ICONE,
            $arquivo->getClientOriginalExtension()
        );

        Storage::disk(self::DISCO)->put($caminho, $conteudo);

        $anterior = $metodo->icone_caminho;

        $metodo->forceFill([
            'icone_caminho' => $caminho,
            'updated_by' => Auth::id(),
        ])->save();

        if ($anterior !== null && $anterior !== $caminho && Storage::disk(self::DISCO)->exists($anterior)) {
            Storage::disk(self::DISCO)->delete($anterior);
        }

        return $caminho;
    }

    /**
     * Remove o ícone do método (arquivo do storage) e zera o registro.
     */
    public function removerIcone(MetodoDownload $metodo): void
    {
        $anterior = $metodo->icone_caminho;

        if ($anterior === null) {
            return;
        }

        $metodo->forceFill([
            'icone_caminho' => null,
            'updated_by' => Auth::id(),
        ])->save();

        if (Storage::disk(self::DISCO)->exists($anterior)) {
            Storage::disk(self::DISCO)->delete($anterior);
        }
    }

    /**
     * Exibe o ícone do método servido pelo controller. Retorna 404 quando
     * não houver ícone cadastrado ou o arquivo não existir.
     */
    public function exibirIcone(MetodoDownload $metodo): Response
    {
        $disco = Storage::disk(self::DISCO);

        if ($metodo->icone_caminho === null || ! $disco->exists($metodo->icone_caminho)) {
            abort(404, 'Ícone não encontrado.');
        }

        return response(
            $disco->get($metodo->icone_caminho),
            200,
            ['Content-Type' => $disco->mimeType($metodo->icone_caminho) ?: 'application/octet-stream']
        );
    }

    /**
     * Retorna a URL pública do ícone quando cadastrado; caso contrário, null.
     */
    public function urlIcone(MetodoDownload $metodo): ?string
    {
        if ($metodo->icone_caminho === null) {
            return null;
        }

        return route('metodos.icone', $metodo);
    }
}
