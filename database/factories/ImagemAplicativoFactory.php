<?php

namespace Database\Factories;

use App\Models\Aplicativo;
use App\Models\ImagemAplicativo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ImagemAplicativo>
 */
class ImagemAplicativoFactory extends Factory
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
            'tipo' => ImagemAplicativo::TIPO_ICONE,
            'caminho' => 'aplicativos/'.fake()->numberBetween(1, 9999).'/imagem-'.fake()->uuid().'.png',
            'ordem' => 0,
        ];
    }
}
