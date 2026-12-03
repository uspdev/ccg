<?php

namespace Database\Factories;

use App\Models\DisciplinasLicenciatura;
use App\Models\DisciplinasLicenciaturasEquivalente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DisciplinasLicenciaturasEquivalente>
 */
class DisciplinasLicenciaturasEquivalenteFactory extends Factory
{
    public function definition(): array
    {
        return [
            // disciplina de licenciatura existente sorteada; cria uma se não houver
            'id_dis_lic' => fn () => DisciplinasLicenciatura::inRandomOrder()->value('id') ?? DisciplinasLicenciatura::factory(),
            'coddis' => fake()->unique()->regexify('FED0[0-9]{3}'), // FED0000 - FED0999
            'tipeqv' => fake()->randomElement(['E', 'OU']), // tipo de equivalência
        ];
    }
}
