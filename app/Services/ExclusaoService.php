<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

/**
 * Serviço de exclusão de registros principais do HUB (FSD seção 18).
 *
 * Centraliza o soft delete, a restauração e a exclusão definitiva. A
 * exclusão definitiva (forceDelete) só é permitida mediante confirmação
 * explícita, evitando remoções acidentais de dados preservados no
 * histórico.
 */
class ExclusaoService
{
    /**
     * Mensagem exibida quando a confirmação explícita não é fornecida.
     */
    public const ERRO_CONFIRMACAO = 'A exclusão definitiva requer confirmação explícita.';

    /**
     * Aplica o soft delete (registro oculto nas listagens, preservado no
     * histórico). Exige que o model utilize a trait SoftDeletes.
     */
    public function excluir(Model $modelo): bool
    {
        return $modelo->delete();
    }

    /**
     * Restaura um registro excluído (soft delete).
     */
    public function restaurar(Model $modelo): bool
    {
        return $modelo->restore();
    }

    /**
     * Exclui definitivamente o registro. Requer confirmação explícita;
     * caso contrário lança uma exceção de domínio.
     */
    public function excluirDefinitivamente(Model $modelo, bool $confirmadoExplicitamente = false): bool
    {
        if (! $confirmadoExplicitamente) {
            throw new \InvalidArgumentException(self::ERRO_CONFIRMACAO);
        }

        return $modelo->forceDelete();
    }
}
