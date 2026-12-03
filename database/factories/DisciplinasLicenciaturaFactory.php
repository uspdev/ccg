<?php

namespace Database\Factories;

use App\Models\Curriculo;
use App\Models\DisciplinasLicenciatura;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DisciplinasLicenciatura>
 */
class DisciplinasLicenciaturaFactory extends Factory
{
    public function definition(): array
    {
        return [
            // currículo existente sorteado; cria um se não houver
            'id_crl' => fn () => Curriculo::inRandomOrder()->value('id') ?? Curriculo::factory(),
            'coddis' => fake()->unique()->regexify('FED0[0-9]{3}'), // FED0000 - FED0999
        ];
    }
}
