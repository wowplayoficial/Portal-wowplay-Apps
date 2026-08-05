<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Auth;

/**
 * Auditoria básica do HUB (FSD seção 17).
 *
 * Preenche automaticamente os campos `created_by` e `updated_by` com o
 * usuário autenticado nas criações e atualizações dos registros principais.
 * Em execução sem usuário autenticado (seeders, console, jobs) os campos
 * permanecem nulos, salvo quando o chamador já os definiu explicitamente.
 */
trait Auditavel
{
    /**
     * Registra os eventos Eloquent que preenchem a auditoria.
     */
    public static function bootAuditavel(): void
    {
        static::creating(function ($modelo) {
            if (Auth::check()) {
                if ($modelo->created_by === null) {
                    $modelo->created_by = Auth::id();
                }
                if ($modelo->updated_by === null) {
                    $modelo->updated_by = Auth::id();
                }
            }
        });

        static::updating(function ($modelo) {
            if (Auth::check()) {
                $modelo->updated_by = Auth::id();
            }
        });
    }
}
