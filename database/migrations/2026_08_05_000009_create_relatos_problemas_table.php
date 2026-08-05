<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Relatos de problemas dos usuários. FSD seção 11.
     */
    public function up(): void
    {
        Schema::create('relatos_problemas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aplicativo_id')->constrained('aplicativos')->cascadeOnDelete();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->text('descricao');
            $table->enum('status', ['aberto', 'em_analise', 'resolvido'])->default('aberto');
            $table->text('resposta')->nullable();
            $table->foreignId('respondido_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->dateTime('respondido_em')->nullable();
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->softDeletes();

            $table->index('usuario_id');
            $table->index('status');
            $table->index('created_at');
            $table->index(['aplicativo_id', 'status']);
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('relatos_problemas');
    }
};
