<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Métodos de download personalizáveis pelo administrador (desvio aprovado
 * do FSD seção 11). Cada método tem um rótulo (nome) e um valor/chave
 * armazenado nas colunas `metodo` de `links_download` e `downloads`.
 */
class MetodoDownload extends Model
{
    /** @use HasFactory<\Database\Factories\MetodoDownloadFactory> */
    use HasFactory, SoftDeletes, Auditavel;

    public const STATUS_ATIVO = 'ativo';
    public const STATUS_INATIVO = 'inativo';

    /**
     * The table associated with the model.
     */
    protected $table = 'metodos_download';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'valor',
        'icone_caminho',
        'status',
        'ordem',
        'created_by',
        'updated_by',
    ];

    /**
     * Indica se o método possui um ícone personalizado cadastrado.
     */
    public function temIcone(): bool
    {
        return $this->icone_caminho !== null;
    }

    /**
     * Escopo: apenas métodos ativos (usados no cadastro de links e no
     * catálogo).
     */
    public function scopeAtivo(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ATIVO);
    }

    /**
     * Links de download que utilizam o método.
     */
    public function linksDownload(): HasMany
    {
        return $this->hasMany(LinkDownload::class, 'metodo', 'valor');
    }

    /**
     * Downloads registrados com o método.
     */
    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class, 'metodo', 'valor');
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
