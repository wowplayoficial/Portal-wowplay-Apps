<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LinkDownload extends Model
{
    /** @use HasFactory<\Database\Factories\LinkDownloadFactory> */
    use HasFactory, SoftDeletes, Auditavel;

    /**
     * Métodos de download suportados.
     */
    public const METODO_AFTV_NEWS = 'aftv_news';
    public const METODO_NTDOWN = 'ntdown';
    public const METODO_DIRETO = 'direto';

    public const STATUS_ATIVO = 'ativo';
    public const STATUS_INATIVO = 'inativo';

    /**
     * Rótulos exibidos para cada método de download.
     *
     * @return array<string, string>
     */
    public static function rotulosMetodos(): array
    {
        return [
            self::METODO_AFTV_NEWS => 'AFTV News Downloader',
            self::METODO_NTDOWN => 'NTDOWN',
            self::METODO_DIRETO => 'Download direto',
        ];
    }

    /**
     * Rótulo exibido para o método do link.
     */
    public function rotuloMetodo(): string
    {
        return self::rotulosMetodos()[$this->metodo] ?? $this->metodo;
    }

    /**
     * The table associated with the model.
     */
    protected $table = 'links_download';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'aplicativo_id',
        'plataforma_id',
        'metodo',
        'url',
        'status',
        'ordem',
        'created_by',
        'updated_by',
    ];

    /**
     * Escopo: apenas links de download ativos (usados no catálogo e no
     * fluxo de download).
     */
    public function scopeAtivo(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ATIVO);
    }

    /**
     * Aplicativo ao qual o link pertence.
     */
    public function aplicativo(): BelongsTo
    {
        return $this->belongsTo(Aplicativo::class);
    }

    /**
     * Plataforma à qual o link se destina.
     */
    public function plataforma(): BelongsTo
    {
        return $this->belongsTo(Plataforma::class);
    }

    /**
     * Usuário que criou o registro.
     */
    public function criadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }

    /**
     * Usuário que atualizou o registro.
     */
    public function atualizadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'updated_by');
    }
}
