<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Vídeos tutoriais independentes cadastrados pelo administrador
 * com suporte à reprodução de múltiplas plataformas de vídeo
 * (YouTube, Google Drive, Vimeo, Loom, Dailymotion e vídeos diretos MP4/WebM).
 */
class VideoTutorial extends Model
{
    use HasFactory, SoftDeletes, Auditavel;

    public const STATUS_ATIVO = 'ativo';
    public const STATUS_INATIVO = 'inativo';

    protected $table = 'videos_tutoriais';

    protected $fillable = [
        'titulo',
        'url',
        'plataforma_dispositivo',
        'descricao',
        'status',
        'ordem',
        'created_by',
        'updated_by',
    ];

    /**
     * Escopo para vídeos tutoriais ativos.
     */
    public function scopeAtivo(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ATIVO);
    }

    /**
     * Detecta o tipo de plataforma do vídeo com base na URL.
     * Retornos possíveis: 'youtube', 'drive', 'vimeo', 'loom', 'dailymotion', 'video_html5', 'iframe'.
     */
    public function tipoMidia(): string
    {
        $url = trim((string) $this->url);
        if (empty($url)) {
            return 'desconhecido';
        }

        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $url)) {
            return 'youtube';
        }

        if (str_contains($url, 'drive.google.com')) {
            return 'drive';
        }

        if (preg_match('/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)/i', $url) || str_contains($url, 'player.vimeo.com')) {
            return 'vimeo';
        }

        if (str_contains($url, 'loom.com')) {
            return 'loom';
        }

        if (str_contains($url, 'dailymotion.com') || str_contains($url, 'dai.ly')) {
            return 'dailymotion';
        }

        if (preg_match('/\.(mp4|webm|ogg|m4v)(\?.*)?$/i', $url)) {
            return 'video_html5';
        }

        return 'iframe';
    }

    /**
     * Retorna o nome amigável da plataforma de vídeo.
     */
    public function nomePlataformaVideo(): string
    {
        return match ($this->tipoMidia()) {
            'youtube' => 'YouTube',
            'drive' => 'Google Drive',
            'vimeo' => 'Vimeo',
            'loom' => 'Loom',
            'dailymotion' => 'Dailymotion',
            'video_html5' => 'Vídeo Direto (MP4)',
            default => 'Player de Vídeo',
        };
    }

    /**
     * Retorna a URL de incorporação (embed) pronta para o iframe do player.
     */
    public function embedUrl(): ?string
    {
        $url = trim((string) $this->url);
        if (empty($url)) {
            return null;
        }

        $tipo = $this->tipoMidia();

        if ($tipo === 'youtube') {
            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $url, $matches)) {
                return 'https://www.youtube-nocookie.com/embed/'.$matches[1].'?autoplay=0&rel=0';
            }
        }

        if ($tipo === 'drive') {
            // Converte links do Google Drive para modo preview (/file/d/{id}/preview)
            if (preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
                return "https://drive.google.com/file/d/{$matches[1]}/preview";
            }
            if (preg_match('/[?&]id=([a-zA-Z0-9_-]+)/', $url, $matches)) {
                return "https://drive.google.com/file/d/{$matches[1]}/preview";
            }
            return str_replace(['/view', '/edit'], '/preview', $url);
        }

        if ($tipo === 'vimeo') {
            if (preg_match('/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)/i', $url, $matches)) {
                return "https://player.vimeo.com/video/{$matches[3]}";
            }
            return $url;
        }

        if ($tipo === 'loom') {
            if (preg_match('/loom\.com\/share\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
                return "https://www.loom.com/embed/{$matches[1]}";
            }
            return $url;
        }

        if ($tipo === 'dailymotion') {
            if (preg_match('/(?:dailymotion\.com\/(?:video|embed\/video)\/|dai\.ly\/)([a-zA-Z0-9]+)/i', $url, $matches)) {
                return "https://www.dailymotion.com/embed/video/{$matches[1]}";
            }
            return $url;
        }

        return $url;
    }

    /**
     * Indica se deve ser renderizado como elemento <video> HTML5.
     */
    public function isHtml5Video(): bool
    {
        return $this->tipoMidia() === 'video_html5';
    }

    /**
     * Retorna o ID do YouTube se for YouTube.
     */
    public function youtubeId(): ?string
    {
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $this->url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Retorna a URL da imagem de capa (thumbnail).
     */
    public function thumbnailUrl(): string
    {
        $ytId = $this->youtubeId();
        if ($ytId) {
            return "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg";
        }

        return asset('img/logo.png');
    }

    public function criadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }

    public function atualizadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'updated_by');
    }
}
