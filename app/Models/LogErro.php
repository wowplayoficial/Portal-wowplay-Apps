<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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
     * Níveis de erro previstos no FSD (seção 19).
     */
    public const NIVEL_ERROR = 'error';
    public const NIVEL_WARNING = 'warning';
    public const NIVEL_CRITICAL = 'critical';
    public const NIVEL_INFO = 'info';

    /**
     * Rótulos exibidos para cada nível na tela administrativa.
     *
     * @return array<string, string>
     */
    public static function rotulosNiveis(): array
    {
        return [
            self::NIVEL_CRITICAL => 'Crítico',
            self::NIVEL_ERROR => 'Erro',
            self::NIVEL_WARNING => 'Aviso',
            self::NIVEL_INFO => 'Informação',
        ];
    }

    /**
     * Rótulo legível de um nível de log.
     */
    public static function rotuloNivel(string $nivel): string
    {
        return self::rotulosNiveis()[$nivel] ?? ucfirst($nivel);
    }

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

    /**
     * Escopo de filtros da consulta administrativa (nível e período por
     * data de registro).
     *
     * @param  array<string, mixed>  $filtros
     */
    public function scopeFiltros(Builder $query, array $filtros): Builder
    {
        $nivel = $filtros['nivel'] ?? null;
        $dataInicio = $filtros['data_inicio'] ?? null;
        $dataFim = $filtros['data_fim'] ?? null;

        $query->when(
            is_string($nivel) && array_key_exists($nivel, self::rotulosNiveis()),
            fn (Builder $q) => $q->where('nivel', $nivel)
        );

        $query->when(
            is_string($dataInicio) && $dataInicio !== '',
            fn (Builder $q) => $q->whereDate('created_at', '>=', $dataInicio)
        );

        $query->when(
            is_string($dataFim) && $dataFim !== '',
            fn (Builder $q) => $q->whereDate('created_at', '<=', $dataFim)
        );

        return $query;
    }
}
