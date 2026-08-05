<?php

namespace Database\Seeders;

use App\Models\Plataforma;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PlataformasSeeder extends Seeder
{
    /**
     * Plataformas fixas do sistema, conforme FSD seção 11.
     */
    public function run(): void
    {
        $plataformas = ['TV Box', 'Fire Stick / Google TV', 'Computador', 'Mobile'];

        foreach ($plataformas as $nome) {
            Plataforma::firstOrCreate(
                ['nome' => $nome],
                ['slug' => Str::slug($nome)]
            );
        }
    }
}
