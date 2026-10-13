<?php

namespace Database\Factories;

use App\Models\VideoTutorial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VideoTutorial>
 */
class VideoTutorialFactory extends Factory
{
    protected $model = VideoTutorial::class;

    public function definition(): array
    {
        return [
            'titulo' => 'Tutorial '.$this->faker->sentence(3),
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'descricao' => $this->faker->paragraph(),
            'status' => VideoTutorial::STATUS_ATIVO,
            'ordem' => 0,
        ];
    }

    public function inativo(): static
    {
        return $this->state(fn () => ['status' => VideoTutorial::STATUS_INATIVO]);
    }
}
