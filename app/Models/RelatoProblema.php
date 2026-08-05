<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RelatoProblema extends Model
{
    /** @use HasFactory<\Database\Factories\RelatoProblemaFactory> */
    use HasFactory, SoftDeletes, Auditavel;

    /**
     * Sequência de status do relato.
     */
    public const STATUS_ABERTO = 'aberto';
    public const STATUS_EM_ANALISE = 'em_analise';
    public const STATUS_RESOLVIDO = 'resolvido';

    /**
     * The table associated with the model.
     */
    protected $table = 'relatos_problemas';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'aplicativo_id',
        'usuario_id',
        'descricao',
        'status',
        'resposta',
        'respondido_por',
        'respondido_em',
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
            'respondido_em' => 'datetime',
        ];
    }

    /**
     * Escopo: relatos de um determinado usuário.
     */
    public function scopeDoUsuario(Builder $query, int $usuarioId): Builder
    {
        return $query->where('usuario_id', $usuarioId);
    }

    /**
     * Aplicativo associado ao relato.
     */
    public function aplicativo(): BelongsTo
    {
        return $this->belongsTo(Aplicativo::class);
    }

    /**
     * Usuário que registrou o relato.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    /**
     * Administrador que respondeu o relato.
     */
    public function respondidoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'respondido_por');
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
