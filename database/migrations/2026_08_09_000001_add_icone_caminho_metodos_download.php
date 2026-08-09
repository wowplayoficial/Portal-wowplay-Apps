<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adiciona o ícone opcional dos métodos de download (mesmo padrão das
     * plataformas). O arquivo é gravado no storage protegido e apenas o
     * caminho relativo fica na tabela, servido via controller.
     */
    public function up(): void
    {
        Schema::table('metodos_download', function (Blueprint $table) {
            $table->string('icone_caminho', 255)->nullable()->after('valor');
        });
    }

    public function down(): void
    {
        Schema::table('metodos_download', function (Blueprint $table) {
            $table->dropColumn('icone_caminho');
        });
    }
};
