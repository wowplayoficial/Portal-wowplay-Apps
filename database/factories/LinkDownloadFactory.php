<?php

namespace Database\Factories;

use App\Models\Aplicativo;
use App\Models\LinkDownload;
use App\Models\Plataforma;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LinkDownload>
 */
class LinkDownloadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'aplicativo_id' => Aplicativo::factory(),
            'plataforma_id' => Plataforma::factory(),
            'metodo' => LinkDownload::METODO_DIRETO,
            'url' => fake()->url(),
            'status' => LinkDownload::STATUS_ATIVO,
            'ordem' => 0,
        ];
    }
}
