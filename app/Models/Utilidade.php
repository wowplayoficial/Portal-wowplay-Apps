<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model para Utilidades (Aplicativos e Painéis externos de apoio).
 */
class Utilidade extends Model
{
    use HasFactory, SoftDeletes, Auditavel;

    public const TIPO_APLICATIVO = 'aplicativo';
    public const TIPO_PAINEL = 'painel';

    public const STATUS_ATIVO = 'ativo';
    public const STATUS_INATIVO = 'inativo';

    protected $table = 'utilidades';

    protected $fillable = [
        'titulo',
        'tipo',
        'url',
        'imagem_caminho',
        'descricao',
        'status',
        'ordem',
        'created_by',
        'updated_by',
    ];

    /**
     * Rótulos legíveis dos tipos de utilidades.
     *
     * @return array<string, string>
     */
    public static function rotulosTipos(): array
    {
        return [
            self::TIPO_APLICATIVO => 'Aplicativo',
            self::TIPO_PAINEL => 'Painel',
        ];
    }

    /**
     * Rótulos legíveis de status.
     *
     * @return array<string, string>
     */
    public static function rotulosStatus(): array
    {
        return [
            self::STATUS_ATIVO => 'Ativo',
            self::STATUS_INATIVO => 'Inativo',
        ];
    }

    /**
     * Escopo para utilidades ativas.
     */
    public function scopeAtivo(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ATIVO);
    }

    /**
     * Escopo para filtrar por tipo (aplicativo / painel).
     */
    public function scopeTipo(Builder $query, ?string $tipo): Builder
    {
        if ($tipo && in_array($tipo, [self::TIPO_APLICATIVO, self::TIPO_PAINEL], true)) {
            return $query->where('tipo', $tipo);
        }

        return $query;
    }

    /**
     * Escopo de filtros para a listagem (busca, status, tipo).
     */
    public function scopeFiltros(Builder $query, array $filtros): Builder
    {
        if (!empty($filtros['busca'])) {
            $termo = '%' . trim($filtros['busca']) . '%';
            $query->where(function (Builder $sub) use ($termo) {
                $sub->where('titulo', 'like', $termo)
                    ->orWhere('descricao', 'like', $termo)
                    ->orWhere('url', 'like', $termo);
            });
        }

        if (!empty($filtros['tipo']) && in_array($filtros['tipo'], [self::TIPO_APLICATIVO, self::TIPO_PAINEL], true)) {
            $query->where('tipo', $filtros['tipo']);
        }

        if (!empty($filtros['status']) && in_array($filtros['status'], [self::STATUS_ATIVO, self::STATUS_INATIVO], true)) {
            $query->where('status', $filtros['status']);
        }

        return $query;
    }

    /**
     * Retorna se a utilidade possui imagem/logo cadastrada.
     */
    public function temImagem(): bool
    {
        return !empty($this->imagem_caminho);
    }

    /**
     * Retorna a URL da imagem/logo da utilidade.
     */
    public function urlImagem(): ?string
    {
        if (!$this->temImagem()) {
            return null;
        }

        return route('utilidades.imagem', $this);
    }

    /**
     * Retorna o rótulo do tipo atual.
     */
    public function rotuloTipo(): string
    {
        return self::rotulosTipos()[$this->tipo] ?? ucfirst($this->tipo);
    }

    /**
     * Retorna o rótulo do status atual.
     */
    public function rotuloStatus(): string
    {
        return self::rotulosStatus()[$this->status] ?? ucfirst($this->status);
    }

    public function criadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }

    public function atualizadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'updated_by');
    }
}
