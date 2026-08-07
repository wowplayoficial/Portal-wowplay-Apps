<?php

namespace Database\Factories;

use App\Models\LogErro;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory de logs de erro para testes e dados de desenvolvimento.
 *
 * @extends Factory<\App\Models\LogErro>
 */
class LogErroFactory extends Factory
{
    protected $model = LogErro::class;

    /**
     * Define o estado padrão do model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nivel' => LogErro::NIVEL_ERROR,
            'mensagem' => $this->faker->sentence(),
            'arquivo' => $this->faker->filePath(),
            'linha' => $this->faker->numberBetween(1, 500),
            'url' => $this->faker->url(),
            'usuario_id' => null,
        ];
    }
}
