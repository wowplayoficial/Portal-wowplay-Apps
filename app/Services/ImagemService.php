<?php

namespace App\Services;

use App\Models\Aplicativo;
use App\Models\ImagemAplicativo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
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
     * Dimensões padrão (largura x altura) por tipo de imagem.
     *
     * O upload é redimensionado para estes padrões proporcionais, evitando
     * que imagens grandes estourem os layouts (catálogo, detalhes e admin).
     */
    public const DIMENSOES_PADRAO = [
        ImagemAplicativo::TIPO_ICONE => ['largura' => 320, 'altura' => 320],
        ImagemAplicativo::TIPO_CAPA => ['largura' => 1024, 'altura' => 576],
        ImagemAplicativo::TIPO_GALERIA => ['largura' => 1024, 'altura' => 576],
    ];

    /**
     * Grava o arquivo no storage protegido, redimensionado para o padrão do
     * tipo, e registra a imagem do aplicativo.
     */
    public function salvar(
        Aplicativo $aplicativo,
        UploadedFile $arquivo,
        string $tipo,
        int $ordem = 0
    ): ImagemAplicativo {
        $caminho = 'aplicativos/'.$arquivo->hashName();
        $origem = $arquivo->getRealPath();
        $conteudo = $this->deveRedimensionar($tipo)
            ? $this->redimensionar($origem, $tipo, $arquivo->getClientOriginalExtension())
            : (string) file_get_contents($origem);
        Storage::disk(self::DISCO)->put($caminho, $conteudo);

        return ImagemAplicativo::create([
            'aplicativo_id' => $aplicativo->id,
            'tipo' => $tipo,
            'caminho' => $caminho,
            'ordem' => $ordem,
        ]);
    }

    /**
     * Retorna a dimensão padrão (largura, altura) de um tipo de imagem.
     *
     * @return array{0:int,1:int}
     */
    public function dimensaoPadrao(string $tipo): array
    {
        $padrao = self::DIMENSOES_PADRAO[$tipo] ?? self::DIMENSOES_PADRAO[ImagemAplicativo::TIPO_CAPA];

        return [$padrao['largura'], $padrao['altura']];
    }

    /**
     * Indica se o upload deve ser redimensionado. Capa e galeria são gravadas
     * como enviadas (originais); apenas o ícone segue o padrão 320x320.
     */
    public function deveRedimensionar(string $tipo): bool
    {
        return $tipo === ImagemAplicativo::TIPO_ICONE;
    }

    /**
     * Regrava uma imagem já registrada no padrão de dimensões do tipo.
     * Usado para padronizar imagens enviadas antes da validação de dimensões.
     */
    public function padronizarExistente(ImagemAplicativo $imagem): void
    {
        $disco = Storage::disk(self::DISCO);

        if (! $disco->exists($imagem->caminho)) {
            return;
        }

        $temp = tempnam(sys_get_temp_dir(), 'hubimg');
        if ($temp === false) {
            return;
        }

        try {
            file_put_contents($temp, $disco->get($imagem->caminho));

            if (! $this->deveRedimensionar($imagem->tipo)) {
                return;
            }

            $conteudo = $this->redimensionar($temp, $imagem->tipo, pathinfo($imagem->caminho, PATHINFO_EXTENSION));
            $disco->put($imagem->caminho, $conteudo);
        } finally {
            @unlink($temp);
        }
    }

    /**
     * Redimensiona a imagem para a dimensão padrão do tipo usando GD.
     *
     * Ajusta em modo "cover" (preenche e centraliza, recortando o excesso)
     * quando a imagem original é maior que o padrão. Imagens menores são
     * mantidas no tamanho original para não perder qualidade. Quando a
     * extensão GD não está disponível ou o formato não é suportado, o
     * conteúdo original é devolvido sem alteração.
     */
    public function redimensionar(string $caminhoOrigem, string $tipo, string $extensao = 'jpg'): string
    {
        [$alvoLargura, $alvoAltura] = $this->dimensaoPadrao($tipo);
        $info = @getimagesize($caminhoOrigem);

        if (! extension_loaded('gd') || $info === false) {
            return (string) file_get_contents($caminhoOrigem);
        }

        [$larguraOrigem, $alturaOrigem, $tipoImagem] = $info;

        $origem = $this->criarImagem($caminhoOrigem, $tipoImagem);
        if ($origem === null) {
            return (string) file_get_contents($caminhoOrigem);
        }

        $escala = max($alvoLargura / $larguraOrigem, $alvoAltura / $alturaOrigem);
        $novaLargura = (int) round($larguraOrigem * $escala);
        $novaAltura = (int) round($alturaOrigem * $escala);
        $x = (int) (($novaLargura - $alvoLargura) / 2);
        $y = (int) (($novaAltura - $alvoAltura) / 2);

        $destino = imagecreatetruecolor($alvoLargura, $alvoAltura);
        if ($destino === false) {
            imagedestroy($origem);

            return (string) file_get_contents($caminhoOrigem);
        }

        $este = $this;
        $transparencia = function () use ($destino, $tipoImagem): void {
            if (in_array($tipoImagem, [IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
                imagealphablending($destino, false);
                imagesavealpha($destino, true);
                $transparente = imagecolorallocatealpha($destino, 0, 0, 0, 127);
                if ($transparente !== false) {
                    imagefill($destino, 0, 0, $transparente);
                }
            }
        };
        $transparencia();

        imagecopyresampled($destino, $origem, 0, 0, $x, $y, $alvoLargura, $alvoAltura, $novaLargura, $novaAltura);

        $conteudo = $this->codificar($destino, $tipoImagem, $extensao);
        imagedestroy($origem);
        imagedestroy($destino);

        return $conteudo;
    }

    /**
     * Cria a imagem GD a partir do arquivo, conforme o tipo detectado.
     */
    private function criarImagem(string $caminho, int $tipoImagem): \GdImage|false
    {
        return match ($tipoImagem) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($caminho),
            IMAGETYPE_PNG => @imagecreatefrompng($caminho),
            IMAGETYPE_WEBP => @imagecreatefromwebp($caminho),
            default => false,
        };
    }

    /**
     * Codifica a imagem redimensionada no mesmo formato original.
     */
    private function codificar(\GdImage $imagem, int $tipoImagem, string $extensao): string
    {
        ob_start();

        if ($tipoImagem === IMAGETYPE_JPEG) {
            imagejpeg($imagem, null, 88);
        } elseif ($tipoImagem === IMAGETYPE_WEBP) {
            imagewebp($imagem, null, 88);
        } else {
            imagepng($imagem);
        }

        $conteudo = ob_get_clean();

        return $conteudo !== false ? $conteudo : '';
    }

    /**
     * Retorna a proporção "largura/altura" da imagem real no storage.
     * Usada para o card assumir a proporção da própria imagem, garantindo
     * preenchimento total sem cortes, independente das dimensões enviadas.
     */
    public function proporcao(ImagemAplicativo $imagem): ?string
    {
        $disco = Storage::disk(self::DISCO);

        if (! $disco->exists($imagem->caminho)) {
            return null;
        }

        $chave = 'proporcao_imagem_' . $imagem->id . '_' . $disco->lastModified($imagem->caminho);

        return Cache::remember($chave, 86400, function () use ($imagem, $disco) {
            $dimensoes = @getimagesize($disco->path($imagem->caminho));

            if ($dimensoes === false || $dimensoes[1] <= 0) {
                return null;
            }

            return $dimensoes[0] . '/' . $dimensoes[1];
        });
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
