<?php

namespace Database\Factories;

use App\Models\Aplicativo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Aplicativo>
 */
class AplicativoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->words(3, true),
            'descricao' => fake()->paragraph(),
            'versao' => fake()->semver(),
            'data_atualizacao' => fake()->date(),
            'status' => Aplicativo::STATUS_ATIVO,
        ];
    }

    /**
     * Define o aplicativo como inativo.
     */
    public function inativo(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Aplicativo::STATUS_INATIVO,
        ]);
    }
}
