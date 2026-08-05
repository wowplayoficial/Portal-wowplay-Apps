<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Links de download dos aplicativos. FSD seção 11.
     */
    public function up(): void
    {
        Schema::create('links_download', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aplicativo_id')->constrained('aplicativos')->cascadeOnDelete();
            $table->foreignId('plataforma_id')->constrained('plataformas')->cascadeOnDelete();
            $table->enum('metodo', ['aftv_news', 'ntdown', 'direto']);
            $table->string('url', 255);
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->softDeletes();

            $table->index('aplicativo_id');
            $table->index('plataforma_id');
            $table->index('status');
            $table->index(['aplicativo_id', 'plataforma_id', 'status']);
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('links_download');
    }
};
