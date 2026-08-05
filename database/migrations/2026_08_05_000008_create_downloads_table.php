<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Histórico de downloads (registro imutável). Sem soft delete nem auditoria.
     * FSD seção 11.
     */
    public function up(): void
    {
        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->foreignId('aplicativo_id')->constrained('aplicativos')->cascadeOnDelete();
            $table->foreignId('plataforma_id')->constrained('plataformas')->cascadeOnDelete();
            $table->enum('metodo', ['aftv_news', 'ntdown', 'direto']);
            $table->dateTime('realizado_em');

            $table->index('usuario_id');
            $table->index('aplicativo_id');
            $table->index('plataforma_id');
            $table->index('metodo');
            $table->index('realizado_em');
            $table->index(['aplicativo_id', 'realizado_em']);
            $table->index(['usuario_id', 'realizado_em']);
            $table->index(['plataforma_id', 'realizado_em']);
            $table->index(['metodo', 'realizado_em']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloads');
    }
};
