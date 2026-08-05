<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Download extends Model
{
    /** @use HasFactory<\Database\Factories\DownloadFactory> */
    use HasFactory;

    /**
     * Métodos de download suportados (mesmos valores de LinkDownload).
     */
    public const METODO_AFTV_NEWS = 'aftv_news';
    public const METODO_NTDOWN = 'ntdown';
    public const METODO_DIRETO = 'direto';

    /**
     * Registro imutável de auditoria de uso: não possui timestamps automáticos.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'usuario_id',
        'aplicativo_id',
        'plataforma_id',
        'metodo',
        'realizado_em',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'realizado_em' => 'datetime',
        ];
    }

    /**
     * Usuário que realizou o download.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    /**
     * Aplicativo baixado.
     */
    public function aplicativo(): BelongsTo
    {
        return $this->belongsTo(Aplicativo::class);
    }

    /**
     * Plataforma utilizada no download.
     */
    public function plataforma(): BelongsTo
    {
        return $this->belongsTo(Plataforma::class);
    }
}
