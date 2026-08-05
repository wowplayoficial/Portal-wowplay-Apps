<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriasSeeder extends Seeder
{
    /**
     * Categorias fixas do catálogo, conforme FSD seção 11.
     */
    public function run(): void
    {
        $categorias = ['TV Box', 'Fire Stick / Google TV', 'Computador', 'Mobile'];

        foreach ($categorias as $nome) {
            Categoria::firstOrCreate(
                ['nome' => $nome],
                ['slug' => Str::slug($nome)]
            );
        }
    }
}
