<?php

namespace Database\Factories;

use App\Models\Curriculo;
use App\Models\DisciplinasOptativasEletiva;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DisciplinasOptativasEletiva>
 */
class DisciplinasOptativasEletivaFactory extends Factory
{
    public function definition(): array
    {
        return [
            // currículo existente sorteado; cria um se não houver
            'id_crl' => fn () => Curriculo::inRandomOrder()->value('id') ?? Curriculo::factory(),
            'coddis' => fake()->unique()->regexify('C[A-Z]{2}0[0-9]{3}'), // CXX0000 - CXX0999
        ];
    }
}
