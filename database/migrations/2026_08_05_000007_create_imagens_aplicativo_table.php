<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Imagens dos aplicativos (ícone, capa e galeria). FSD seção 11.
     */
    public function up(): void
    {
        Schema::create('imagens_aplicativo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aplicativo_id')->constrained('aplicativos')->cascadeOnDelete();
            $table->enum('tipo', ['icone', 'capa', 'galeria']);
            $table->string('caminho', 255);
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->softDeletes();

            $table->index('aplicativo_id');
            $table->index('tipo');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagens_aplicativo');
    }
};
