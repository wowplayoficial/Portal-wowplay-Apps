<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Dados iniciais obrigatórios da instalação.
     */
    public function run(): void
    {
        $this->call([
            PrimeiroAdministradorSeeder::class,
            CategoriasSeeder::class,
            PlataformasSeeder::class,
            MetodosDownloadSeeder::class,
            UtilidadeSeeder::class,
        ]);
    }
}
