<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plataforma extends Model
{
    /** @use HasFactory<\Database\Factories\PlataformaFactory> */
    use HasFactory, SoftDeletes, Auditavel;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'slug',
        'icone_caminho',
        'created_by',
        'updated_by',
    ];

    /**
     * Indica se a plataforma possui um ícone personalizado cadastrado.
     */
    public function temIcone(): bool
    {
        return $this->icone_caminho !== null;
    }

    /**
     * Aplicativos compatíveis com a plataforma (muitos para muitos).
     */
    public function aplicativos(): BelongsToMany
    {
        return $this->belongsToMany(Aplicativo::class, 'aplicativo_plataforma');
    }

    /**
     * Links de download disponíveis para a plataforma.
     */
    public function linksDownload(): HasMany
    {
        return $this->hasMany(LinkDownload::class);
    }

    /**
     * Downloads registrados pela plataforma.
     */
    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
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
