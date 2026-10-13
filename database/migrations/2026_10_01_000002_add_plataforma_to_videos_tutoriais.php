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
        Schema::table('videos_tutoriais', function (Blueprint $table) {
            $table->string('plataforma_dispositivo', 100)->nullable()->default('Geral / Todas')->after('url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('videos_tutoriais', function (Blueprint $table) {
            $table->dropColumn('plataforma_dispositivo');
        });
    }
};
