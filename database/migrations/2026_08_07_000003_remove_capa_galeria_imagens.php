<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Remove os tipos "capa" e "galeria" das imagens dos aplicativos.
 *
 * Decisão do usuário: o sistema passa a trabalhar apenas com o ícone do
 * aplicativo. Os registros existentes recebem soft delete e os arquivos
 * correspondentes são removidos do storage protegido.
 */
return new class extends Migration
{
    public function up(): void
    {
        $caminhos = DB::table('imagens_aplicativo')
            ->whereIn('tipo', ['capa', 'galeria'])
            ->pluck('caminho');

        DB::table('imagens_aplicativo')
            ->whereIn('tipo', ['capa', 'galeria'])
            ->update(['tipo' => 'icone', 'deleted_at' => now()]);

        foreach ($caminhos as $caminho) {
            if ($caminho && Storage::disk('local')->exists($caminho)) {
                Storage::disk('local')->delete($caminho);
            }
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE imagens_aplicativo MODIFY tipo ENUM('icone') NOT NULL DEFAULT 'icone'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE imagens_aplicativo MODIFY tipo ENUM('icone', 'capa', 'galeria') NOT NULL DEFAULT 'icone'");
        }
    }
};
