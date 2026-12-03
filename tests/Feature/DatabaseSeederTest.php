<?php

namespace Tests\Feature;

use App\Models\Curriculo;
use App\Models\DisciplinasLicenciatura;
use App\Models\DisciplinasLicenciaturasEquivalente;
use App\Models\DisciplinasObrigatoria;
use App\Models\DisciplinasObrigatoriasEquivalente;
use App\Models\DisciplinasOptativasEletiva;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_popula_curriculos_e_disciplinas(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(30, Curriculo::count());
        $this->assertSame(150, DisciplinasLicenciatura::count());
        $this->assertSame(300, DisciplinasLicenciaturasEquivalente::count());
        $this->assertSame(300, DisciplinasObrigatoria::count());
        $this->assertSame(600, DisciplinasObrigatoriasEquivalente::count());
        $this->assertSame(150, DisciplinasOptativasEletiva::count());
    }

    public function test_factory_de_disciplina_cria_curriculo_quando_nao_existe(): void
    {
        $disciplina = DisciplinasObrigatoria::factory()->create();

        $this->assertSame(1, Curriculo::count());
        $this->assertSame(Curriculo::first()->id, $disciplina->id_crl);
    }

    public function test_factory_de_usuario_preenche_codpes(): void
    {
        $user = User::factory()->create();

        $this->assertNotNull($user->fresh()->codpes);
        $this->assertSame($user->id, User::where('codpes', $user->codpes)->value('id'));
    }
}
