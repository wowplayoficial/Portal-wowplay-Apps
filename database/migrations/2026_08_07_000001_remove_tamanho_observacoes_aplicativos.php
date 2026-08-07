<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Remove os campos "tamanho_arquivo" e "observacoes" da tabela de aplicativos
 * (removidos do formulário e do catálogo a pedido do usuário).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aplicativos', function (Blueprint $table) {
            $table->dropColumn(['tamanho_arquivo', 'observacoes']);
        });
    }

    public function down(): void
    {
        Schema::table('aplicativos', function (Blueprint $table) {
            $table->string('tamanho_arquivo', 50)->nullable();
            $table->text('observacoes')->nullable();
        });
    }
};
