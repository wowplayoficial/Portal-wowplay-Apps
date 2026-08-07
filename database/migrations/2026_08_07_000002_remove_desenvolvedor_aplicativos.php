<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Remove o campo "desenvolvedor" da tabela de aplicativos
 * (removido do formulário e do catálogo a pedido do usuário).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aplicativos', function (Blueprint $table) {
            $table->dropColumn('desenvolvedor');
        });
    }

    public function down(): void
    {
        Schema::table('aplicativos', function (Blueprint $table) {
            $table->string('desenvolvedor', 150);
        });
    }
};
