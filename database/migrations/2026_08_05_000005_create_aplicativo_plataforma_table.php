<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pivô entre aplicativos e plataformas compatíveis (muitos para muitos). FSD seção 11.
     */
    public function up(): void
    {
        Schema::create('aplicativo_plataforma', function (Blueprint $table) {
            $table->foreignId('aplicativo_id')->constrained('aplicativos')->cascadeOnDelete();
            $table->foreignId('plataforma_id')->constrained('plataformas')->cascadeOnDelete();

            $table->primary(['aplicativo_id', 'plataforma_id']);
            $table->index('plataforma_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aplicativo_plataforma');
    }
};
