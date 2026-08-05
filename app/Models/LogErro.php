<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogErro extends Model
{
    /** @use HasFactory<\Database\Factories\LogErroFactory> */
    use HasFactory;

    /**
     * Apenas a data de criação é preenchida automaticamente.
     */
    public const UPDATED_AT = null;

    /**
     * The table associated with the model.
     */
    protected $table = 'logs_erros';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nivel',
        'mensagem',
        'arquivo',
        'linha',
        'url',
        'usuario_id',
    ];

    /**
     * Usuário autenticado no momento do erro (quando aplicável).
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }
}
