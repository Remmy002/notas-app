<?php

namespace Database\Factories;

use App\Models\Nota;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Nota>
 */
class NotaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo'    => fake()->sentence(4),
            'contenido' => fake()->paragraph(3),
            'categoria' => fake()->randomElement(['Personal','Trabajo','Estudio','Ideas']),
            'fijada'    => fake()->boolean(20),
        ];
    }
}
