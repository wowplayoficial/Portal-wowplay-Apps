<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela de usuários do HUB (usuarios), além das tabelas padrão
     * do framework para autenticação e sessão. Conforme o FSD, a tabela
     * "usuarios" substitui a tabela "users" padrão do Laravel.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 150);
            $table->string('email', 190)->unique();
            $table->string('senha_hash', 255);
            $table->enum('perfil', ['usuario', 'administrador'])->default('usuario');
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->boolean('deve_trocar_senha')->default(false);
            $table->unsignedTinyInteger('tentativas_login')->default(0);
            $table->dateTime('bloqueado_ate')->nullable();
            $table->dateTime('ultimo_login_em')->nullable();
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->softDeletes();

            $table->index('nome');
            $table->index('perfil');
            $table->index('status');
            $table->index('deleted_at');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('usuarios');
    }
};
