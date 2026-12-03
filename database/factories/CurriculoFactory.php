<?php

namespace Database\Factories;

use App\Models\Curriculo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Curriculo>
 */
class CurriculoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codcur' => fake()->numberBetween(27010, 27700),
            'codhab' => fake()->numberBetween(101, 901),
            'dtainicrl' => fake()->date('Y-m-d'),
            'numcredisoptelt' => fake()->numberBetween(10, 50),
            'numcredisoptliv' => fake()->numberBetween(1, 20),
        ];
    }
}
