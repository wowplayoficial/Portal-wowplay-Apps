<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Logs de erros do sistema. FSD seção 11.
     */
    public function up(): void
    {
        Schema::create('logs_erros', function (Blueprint $table) {
            $table->id();
            $table->string('nivel', 20);
            $table->text('mensagem');
            $table->string('arquivo', 255)->nullable();
            $table->unsignedInteger('linha')->nullable();
            $table->string('url', 255)->nullable();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamp('created_at')->nullable();

            $table->index('nivel');
            $table->index('created_at');
            $table->index('usuario_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs_erros');
    }
};
