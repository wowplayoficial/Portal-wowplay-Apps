<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('utilidades', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 100);
            $table->string('tipo', 30)->default('aplicativo'); // 'aplicativo' ou 'painel'
            $table->string('url', 2048);
            $table->string('imagem_caminho', 255)->nullable();
            $table->text('descricao')->nullable();
            $table->string('status', 20)->default('ativo');
            $table->integer('ordem')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('usuarios')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('usuarios')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilidades');
    }
};
