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
     * Ordem da sequência de status (Aberto → Em análise → Resolvido).
     *
     * @return array<string, int>
     */
    public static function ordemStatus(): array
    {
        return [
            self::STATUS_ABERTO => 0,
            self::STATUS_EM_ANALISE => 1,
            self::STATUS_RESOLVIDO => 2,
        ];
    }

    /**
     * Rótulos exibidos para cada status do relato.
     *
     * @return array<string, string>
     */
    public static function rotulosStatus(): array
    {
        return [
            self::STATUS_ABERTO => 'Aberto',
            self::STATUS_EM_ANALISE => 'Em análise',
            self::STATUS_RESOLVIDO => 'Resolvido',
        ];
    }

    /**
     * Rótulo exibido para o status do relato.
     */
    public function rotuloStatus(): string
    {
        return self::rotulosStatus()[$this->status] ?? $this->status;
    }

    /**
     * Verifica se o relato pode avançar (ou se manter) para o novo status,
     * respeitando a sequência Aberto → Em análise → Resolvido. Retrocessos
     * são rejeitados.
     */
    public function podeAvancarPara(string $novoStatus): bool
    {
        $ordem = self::ordemStatus();

        if (! isset($ordem[$this->status], $ordem[$novoStatus])) {
            return false;
        }

        return $ordem[$novoStatus] >= $ordem[$this->status];
    }

    /**
     * Complementa a descrição do relato com um texto adicional (permitido
     * ao autor apenas enquanto o status é "Aberto"). O texto é anexado com
     * a data, preservando o histórico da descrição original.
     */
    public function complementar(string $texto): void
    {
        $complemento = trim($texto);

        if ($complemento === '') {
            return;
        }

        $rotulo = now()->format('d/m/Y H:i');
        $this->descricao = trim($this->descricao)."\n\n— Complemento em {$rotulo} —\n{$complemento}";
    }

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
     * Escopo de filtros da gestão administrativa (status, aplicativo e
     * período pela data de criação).
     *
     * @param  array<string, mixed>  $filtros
     */
    public function scopeFiltros(Builder $query, array $filtros): Builder
    {
        $status = $filtros['status'] ?? null;
        $aplicativo = $filtros['aplicativo'] ?? null;
        $dataInicio = $filtros['data_inicio'] ?? null;
        $dataFim = $filtros['data_fim'] ?? null;

        $query->when(
            is_string($status) && array_key_exists($status, self::ordemStatus()),
            fn (Builder $q) => $q->where('status', $status)
        );

        $query->when(
            is_numeric($aplicativo) && (int) $aplicativo > 0,
            fn (Builder $q) => $q->where('aplicativo_id', (int) $aplicativo)
        );

        $query->when(
            is_string($dataInicio) && $dataInicio !== '' && strtotime($dataInicio) !== false,
            fn (Builder $q) => $q->whereDate('created_at', '>=', $dataInicio)
        );

        $query->when(
            is_string($dataFim) && $dataFim !== '' && strtotime($dataFim) !== false,
            fn (Builder $q) => $q->whereDate('created_at', '<=', $dataFim)
        );

        return $query;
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
