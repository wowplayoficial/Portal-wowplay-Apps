<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Configuracao extends Model
{
    /** @use HasFactory<\Database\Factories\ConfiguracaoFactory> */
    use HasFactory, SoftDeletes, Auditavel;

    /**
     * Chaves de configuração previstas no FSD.
     */
    public const CHAVE_NOME_SISTEMA = 'nome_sistema';
    public const CHAVE_LOGO = 'logo';
    public const CHAVE_TEMPO_SESSAO = 'tempo_sessao';
    public const CHAVE_EMAIL_CONTATO = 'email_contato';
    public const CHAVE_LIMITE_TENTATIVAS_LOGIN = 'limite_tentativas_login';

    /**
     * The table associated with the model.
     */
    protected $table = 'configuracoes';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'chave',
        'valor',
        'created_by',
        'updated_by',
    ];

    /**
     * Retorna o valor de uma configuração pelo nome da chave, usando o
     * valor padrão quando a chave não existir no banco (fallback).
     */
    public static function valor(string $chave, ?string $padrao = null): ?string
    {
        $registro = static::query()->where('chave', $chave)->first();

        return $registro?->valor ?? $padrao;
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
