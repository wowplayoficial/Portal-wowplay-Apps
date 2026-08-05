<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Usuario>
 */
class UsuarioFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'senha_hash' => static::$password ??= Hash::make('password'),
            'perfil' => \App\Models\Usuario::PERFIL_USUARIO,
            'status' => 'ativo',
            'deve_trocar_senha' => false,
            'tentativas_login' => 0,
        ];
    }

    /**
     * Indicate that the model should be an administrator.
     */
    public function administrador(): static
    {
        return $this->state(fn (array $attributes) => [
            'perfil' => \App\Models\Usuario::PERFIL_ADMINISTRADOR,
        ]);
    }
}
