<?php

namespace Tests\Feature;

use App\Models\Curriculo;
use App\Models\DisciplinasObrigatoria;
use App\Models\DisciplinasOptativasEletiva;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;
use Uspdev\Replicado\Replicado;

/**
 * Listagem de currículos: com ?ano=Tudo a página deixava de responder, porque cada linha consultava
 * o banco e o replicado (inclusive o nome de cada disciplina no modal de exclusão).
 */
class CurriculosIndexTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Replicado::setConfig(['fake' => true]);
    }

    protected function tearDown(): void
    {
        Replicado::setConfig(['reset' => true]);
        parent::tearDown();
    }

    private function secretaria(): User
    {
        $user = User::factory()->create();
        $user->criarPermissoesPadrao();
        $user->givePermissionTo(Permission::findByName('manager', User::$hierarquiaNs));

        return $user;
    }

    public function test_tudo_lista_todos_os_curriculos_com_numero_fixo_de_consultas(): void
    {
        $comDisciplinas = Curriculo::factory()->create(['dtainicrl' => '2019-01-01']);
        DisciplinasObrigatoria::factory()->create(['id_crl' => $comDisciplinas->id, 'coddis' => 'OBR0001']);
        DisciplinasOptativasEletiva::factory()->create(['id_crl' => $comDisciplinas->id, 'coddis' => 'ELT0001']);
        $semDisciplinas = Curriculo::factory()->create(['dtainicrl' => '2020-01-01']);
        Curriculo::factory()->count(40)->create();
        $user = $this->secretaria();

        DB::enableQueryLog();
        $response = $this->actingAs($user)->get('/curriculos?ano=Tudo');
        $consultas = count(DB::getQueryLog());

        $response->assertOk()
            // currículo com disciplinas: modal de exclusão com os códigos
            ->assertSee("diciplinas{$comDisciplinas->id}", false)
            ->assertSee('OBR0001')
            ->assertSee('ELT0001')
            // currículo sem disciplinas: exclusão direta, sem modal
            ->assertSee("action=\"/curriculos/{$semDisciplinas->id}\"", false)
            ->assertDontSee("diciplinas{$semDisciplinas->id}", false);

        // Antes eram 6 consultas por currículo (42 currículos); agora não depende da quantidade
        $this->assertLessThan(20, $consultas, "Consultas ao banco: $consultas");
    }

    public function test_ano_especifico_lista_so_o_ano(): void
    {
        Curriculo::factory()->create(['codcur' => 1111, 'dtainicrl' => '2019-01-01']);
        Curriculo::factory()->create(['codcur' => 2222, 'dtainicrl' => '2020-01-01']);

        $this->actingAs($this->secretaria())
            ->get('/curriculos?ano=2019')
            ->assertOk()
            ->assertSee('1111 - ')
            ->assertDontSee('2222 - ');
    }
}
