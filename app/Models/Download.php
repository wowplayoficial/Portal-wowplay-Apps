<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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
     * Escopo de filtros do relatório de downloads (período pela data de
     * realização, plataforma, método, usuário e aplicativo). Todos os
     * filtros são opcionais.
     *
     * @param  array<string, mixed>  $filtros
     */
    public function scopeFiltros(Builder $query, array $filtros): Builder
    {
        $dataInicio = $filtros['data_inicio'] ?? null;
        $dataFim = $filtros['data_fim'] ?? null;
        $plataforma = $filtros['plataforma'] ?? null;
        $metodo = $filtros['metodo'] ?? null;
        $usuario = $filtros['usuario'] ?? null;
        $aplicativo = $filtros['aplicativo'] ?? null;

        $query->when(
            is_string($dataInicio) && $dataInicio !== '' && strtotime($dataInicio) !== false,
            fn (Builder $q) => $q->whereDate('realizado_em', '>=', $dataInicio)
        );

        $query->when(
            is_string($dataFim) && $dataFim !== '' && strtotime($dataFim) !== false,
            fn (Builder $q) => $q->whereDate('realizado_em', '<=', $dataFim)
        );

        $query->when(
            is_numeric($plataforma) && (int) $plataforma > 0,
            fn (Builder $q) => $q->where('plataforma_id', (int) $plataforma)
        );

        $query->when(
            is_string($metodo) && array_key_exists($metodo, LinkDownload::rotulosMetodos()),
            fn (Builder $q) => $q->where('metodo', $metodo)
        );

        $query->when(
            is_numeric($usuario) && (int) $usuario > 0,
            fn (Builder $q) => $q->where('usuario_id', (int) $usuario)
        );

        $query->when(
            is_numeric($aplicativo) && (int) $aplicativo > 0,
            fn (Builder $q) => $q->where('aplicativo_id', (int) $aplicativo)
        );

        return $query;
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
