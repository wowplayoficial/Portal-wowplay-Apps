<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Altera a coluna `metodo` de `links_download` e `downloads` de ENUM
     * para VARCHAR(50), permitindo métodos de download personalizados
     * cadastrados pelo administrador (desvio aprovado do FSD).
     */
    public function up(): void
    {
        Schema::table('links_download', function (Blueprint $table) {
            $table->string('metodo', 50)->change();
        });

        Schema::table('downloads', function (Blueprint $table) {
            $table->string('metodo', 50)->change();
        });
    }

    public function down(): void
    {
        Schema::table('links_download', function (Blueprint $table) {
            $table->enum('metodo', ['aftv_news', 'ntdown', 'direto'])->change();
        });

        Schema::table('downloads', function (Blueprint $table) {
            $table->enum('metodo', ['aftv_news', 'ntdown', 'direto'])->change();
        });
    }
};
