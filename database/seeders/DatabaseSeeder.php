<?php

namespace Database\Seeders;

use App\Models\Curriculo;
use App\Models\DisciplinasLicenciatura;
use App\Models\DisciplinasLicenciaturasEquivalente;
use App\Models\DisciplinasObrigatoria;
use App\Models\DisciplinasObrigatoriasEquivalente;
use App\Models\DisciplinasOptativasEletiva;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Popula o banco local com dados fictícios.
     */
    public function run(): void
    {
        $quantidades = [
            'Currículos' => [Curriculo::class, 30],
            'Disciplinas Licenciaturas' => [DisciplinasLicenciatura::class, 150],
            'Disciplinas Licenciaturas Equivalentes' => [DisciplinasLicenciaturasEquivalente::class, 300],
            'Disciplinas Obrigatórias' => [DisciplinasObrigatoria::class, 300],
            'Disciplinas Obrigatórias Equivalentes' => [DisciplinasObrigatoriasEquivalente::class, 600],
            'Disciplinas Optativas Eletivas' => [DisciplinasOptativasEletiva::class, 150],
        ];

        foreach ($quantidades as $descricao => [$model, $quantidade]) {
            $this->command?->info("Criando {$quantidade} {$descricao}...");
            $model::factory()->count($quantidade)->create();
        }
    }
}
