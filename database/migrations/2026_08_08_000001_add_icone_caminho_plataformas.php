<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adiciona o ícone opcional das plataformas (FSD seção 11).
     *
     * O arquivo é gravado no storage protegido e apenas o caminho relativo
     * fica na tabela, servido via controller (mesmo padrão das imagens).
     */
    public function up(): void
    {
        Schema::table('plataformas', function (Blueprint $table) {
            $table->string('icone_caminho', 255)->nullable()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('plataformas', function (Blueprint $table) {
            $table->dropColumn('icone_caminho');
        });
    }
};
