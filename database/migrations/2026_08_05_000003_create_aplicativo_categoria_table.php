<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pivô entre aplicativos e categorias (muitos para muitos). FSD seção 11.
     */
    public function up(): void
    {
        Schema::create('aplicativo_categoria', function (Blueprint $table) {
            $table->foreignId('aplicativo_id')->constrained('aplicativos')->cascadeOnDelete();
            $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();

            $table->primary(['aplicativo_id', 'categoria_id']);
            $table->index('categoria_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aplicativo_categoria');
    }
};
