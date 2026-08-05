<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Aplicativo extends Model
{
    /** @use HasFactory<\Database\Factories\AplicativoFactory> */
    use HasFactory, SoftDeletes, Auditavel;

    public const STATUS_ATIVO = 'ativo';
    public const STATUS_INATIVO = 'inativo';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'descricao',
        'versao',
        'desenvolvedor',
        'data_atualizacao',
        'tamanho_arquivo',
        'observacoes',
        'status',
        'link_youtube',
        'link_google_drive',
        'created_by',
        'updated_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_atualizacao' => 'date',
        ];
    }

    /**
     * Escopo: apenas aplicativos ativos (usado no catálogo).
     */
    public function scopeAtivo(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ATIVO);
    }

    /**
     * Categorias do aplicativo (muitos para muitos).
     */
    public function categorias(): BelongsToMany
    {
        return $this->belongsToMany(Categoria::class, 'aplicativo_categoria');
    }

    /**
     * Plataformas compatíveis (muitos para muitos).
     */
    public function plataformas(): BelongsToMany
    {
        return $this->belongsToMany(Plataforma::class, 'aplicativo_plataforma');
    }

    /**
     * Links de download do aplicativo.
     */
    public function linksDownload(): HasMany
    {
        return $this->hasMany(LinkDownload::class);
    }

    /**
     * Imagens do aplicativo (ícone, capa e galeria).
     */
    public function imagens(): HasMany
    {
        return $this->hasMany(ImagemAplicativo::class);
    }

    /**
     * Downloads registrados do aplicativo.
     */
    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
    }

    /**
     * Relatos de problemas vinculados ao aplicativo.
     */
    public function relatosProblemas(): HasMany
    {
        return $this->hasMany(RelatoProblema::class);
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
