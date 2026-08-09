<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Métodos de download personalizáveis pelo administrador. Desvio
     * aprovado do FSD (seção 11), que definia métodos fixos: o sistema
     * agora permite cadastrar métodos além de AFTV News Downloader,
     * NTDOWN e Download direto. FSD seção 11.
     */
    public function up(): void
    {
        Schema::create('metodos_download', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->string('valor', 50)->unique();
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->softDeletes();

            $table->index('nome');
            $table->index('status');
            $table->index('ordem');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metodos_download');
    }
};
