<?php

namespace Database\Factories;

use App\Models\Aplicativo;
use App\Models\RelatoProblema;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RelatoProblema>
 */
class RelatoProblemaFactory extends Factory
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
            'usuario_id' => Usuario::factory(),
            'descricao' => fake()->paragraph(),
            'status' => RelatoProblema::STATUS_ABERTO,
        ];
    }

    /**
     * Define o relato como "Em análise".
     */
    public function emAnalise(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RelatoProblema::STATUS_EM_ANALISE,
        ]);
    }

    /**
     * Define o relato como "Resolvido".
     */
    public function resolvido(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RelatoProblema::STATUS_RESOLVIDO,
        ]);
    }
}
