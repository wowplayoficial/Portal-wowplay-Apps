<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabela de aplicativos do catálogo. Conforme FSD seção 11.
     */
    public function up(): void
    {
        Schema::create('aplicativos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 190);
            $table->text('descricao');
            $table->string('versao', 50);
            $table->string('desenvolvedor', 150);
            $table->date('data_atualizacao');
            $table->string('tamanho_arquivo', 50)->nullable();
            $table->text('observacoes')->nullable();
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->string('link_youtube', 255)->nullable();
            $table->string('link_google_drive', 255)->nullable();
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->softDeletes();

            $table->index('status');
            $table->index('nome');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aplicativos');
    }
};
