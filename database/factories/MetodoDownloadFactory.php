<?php

namespace Database\Factories;

use App\Models\MetodoDownload;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MetodoDownload>
 */
class MetodoDownloadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $palavra = fake()->unique()->word();

        return [
            'nome' => ucfirst($palavra),
            'valor' => strtolower($palavra),
            'status' => MetodoDownload::STATUS_ATIVO,
            'ordem' => 0,
        ];
    }
}
