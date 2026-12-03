<?php

namespace Database\Factories;

use App\Models\DisciplinasObrigatoria;
use App\Models\DisciplinasObrigatoriasEquivalente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DisciplinasObrigatoriasEquivalente>
 */
class DisciplinasObrigatoriasEquivalenteFactory extends Factory
{
    public function definition(): array
    {
        return [
            // disciplina obrigatória existente sorteada; cria uma se não houver
            'id_dis_obr' => fn () => DisciplinasObrigatoria::inRandomOrder()->value('id') ?? DisciplinasObrigatoria::factory(),
            'coddis' => fake()->unique()->regexify('C[A-Z]{2}0[0-9]{3}'), // CXX0000 - CXX0999
            'tipeqv' => fake()->randomElement(['E', 'OU']), // tipo de equivalência
        ];
    }
}
