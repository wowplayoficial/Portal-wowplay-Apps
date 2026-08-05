<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImagemAplicativo extends Model
{
    /** @use HasFactory<\Database\Factories\ImagemAplicativoFactory> */
    use HasFactory, SoftDeletes, Auditavel;

    /**
     * Tipos de imagem suportados.
     */
    public const TIPO_ICONE = 'icone';
    public const TIPO_CAPA = 'capa';
    public const TIPO_GALERIA = 'galeria';

    /**
     * The table associated with the model.
     */
    protected $table = 'imagens_aplicativo';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'aplicativo_id',
        'tipo',
        'caminho',
        'ordem',
        'created_by',
        'updated_by',
    ];

    /**
     * Aplicativo ao qual a imagem pertence.
     */
    public function aplicativo(): BelongsTo
    {
        return $this->belongsTo(Aplicativo::class);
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
