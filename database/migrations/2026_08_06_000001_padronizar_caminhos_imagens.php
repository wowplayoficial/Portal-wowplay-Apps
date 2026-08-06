<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Padroniza o caminho das imagens, removendo a pasta do id do aplicativo
 * (aplicativos/{id}/arquivo.ext => aplicativos/arquivo.ext). Move os arquivos
 * no storage protegido e atualiza os registros, inclusive os soft-deleted.
 */
return new class extends Migration
{
    public function up(): void
    {
        $disco = Storage::disk('local');
        $prefixo = 'aplicativos/';

        DB::table('imagens_aplicativo')->orderBy('id')->get()
            ->each(function ($registro) use ($disco, $prefixo): void {
                $caminho = $registro->caminho;

                if (! is_string($caminho) || ! str_starts_with($caminho, $prefixo)) {
                    return;
                }

                $restante = substr($caminho, strlen($prefixo));
                $partes = explode('/', $restante);

                if (count($partes) < 2 || $partes[0] === '') {
                    return;
                }

                $novoCaminho = $prefixo.end($partes);

                if ($caminho === $novoCaminho) {
                    return;
                }

                if ($disco->exists($caminho) && ! $disco->exists($novoCaminho)) {
                    $disco->move($caminho, $novoCaminho);
                }

                DB::table('imagens_aplicativo')
                    ->where('id', $registro->id)
                    ->update(['caminho' => $novoCaminho]);
            });
    }

    public function down(): void
    {
        // Não há reversão segura do caminho dos arquivos (dados).
    }
};
