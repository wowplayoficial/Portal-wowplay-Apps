<?php

namespace App\Models;

use App\Models\Concerns\Auditavel;
use App\Notifications\RedefinicaoSenha;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Usuario extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UsuarioFactory> */
    use HasFactory, Notifiable, SoftDeletes, Auditavel;

    /**
     * Perfis de usuário aceitos no HUB.
     */
    public const PERFIL_USUARIO = 'usuario';
    public const PERFIL_ADMINISTRADOR = 'administrador';

    /**
     * Status do usuário.
     */
    public const STATUS_ATIVO = 'ativo';
    public const STATUS_INATIVO = 'inativo';

    /**
     * The table associated with the model.
     */
    protected $table = 'usuarios';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'email',
        'senha_hash',
        'perfil',
        'status',
        'deve_trocar_senha',
        'tentativas_login',
        'bloqueado_ate',
        'ultimo_login_em',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'senha_hash',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'senha_hash' => 'hashed',
            'deve_trocar_senha' => 'boolean',
            'bloqueado_ate' => 'datetime',
            'ultimo_login_em' => 'datetime',
        ];
    }

    /**
     * Obtém a senha (hash) usada pelo guard de autenticação.
     */
    public function getAuthPassword(): string
    {
        return $this->senha_hash;
    }

    /**
     * Verifica se o usuário é administrador.
     */
    public function ehAdministrador(): bool
    {
        return $this->perfil === self::PERFIL_ADMINISTRADOR;
    }

    /**
     * Verifica se o usuário está ativo.
     */
    public function estaAtivo(): bool
    {
        return $this->status === 'ativo';
    }

    /**
     * Verifica se o usuário está temporariamente bloqueado por tentativas.
     */
    public function estaBloqueado(): bool
    {
        return $this->bloqueado_ate !== null && $this->bloqueado_ate->isFuture();
    }

    /**
     * Envia a notificação de redefinição de senha com o token gerado.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new RedefinicaoSenha($token));
    }

    /**
     * Escopo de filtros da listagem administrativa (status, perfil e busca
     * por nome ou e-mail).
     *
     * @param  array<string, mixed>  $filtros
     */
    public function scopeFiltros(Builder $query, array $filtros): Builder
    {
        $status = $filtros['status'] ?? null;
        $perfil = $filtros['perfil'] ?? null;
        $busca = $filtros['busca'] ?? null;

        $query->when(
            is_string($status) && in_array($status, [self::STATUS_ATIVO, self::STATUS_INATIVO], true),
            fn (Builder $q) => $q->where('status', $status)
        );

        $query->when(
            is_string($perfil) && in_array($perfil, [self::PERFIL_USUARIO, self::PERFIL_ADMINISTRADOR], true),
            fn (Builder $q) => $q->where('perfil', $perfil)
        );

        $query->when(
            is_string($busca) && trim($busca) !== '',
            fn (Builder $q) => $q->where(function (Builder $q2) use ($busca) {
                $termo = trim($busca);
                $q2->where('nome', 'like', '%'.$termo.'%')
                    ->orWhere('email', 'like', '%'.$termo.'%');
            })
        );

        return $query;
    }

    /**
     * Downloads realizados pelo usuário.
     */
    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class, 'usuario_id');
    }

    /**
     * Relatos de problemas abertos pelo usuário.
     */
    public function relatosProblemas(): HasMany
    {
        return $this->hasMany(RelatoProblema::class, 'usuario_id');
    }
}
