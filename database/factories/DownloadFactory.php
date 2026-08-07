<?php

namespace Database\Factories;

use App\Models\Aplicativo;
use App\Models\Download;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Download>
 */
class DownloadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'aplicativo_id' => Aplicativo::factory(),
            'plataforma_id' => Plataforma::factory(),
            'metodo' => fake()->randomElement([
                LinkDownload::METODO_AFTV_NEWS,
                LinkDownload::METODO_NTDOWN,
                LinkDownload::METODO_DIRETO,
            ]),
            'realizado_em' => now(),
        ];
    }
}
