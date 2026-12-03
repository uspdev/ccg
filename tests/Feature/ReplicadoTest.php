<?php

namespace Tests\Feature;

use App\Ccg\Aluno;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;
use Uspdev\Replicado\Replicado;

/**
 * Usa o modo fake do uspdev/replicado (dados fixos em vendor/uspdev/replicado/resources/fake),
 * que ignora os filtros das consultas.
 */
class ReplicadoTest extends TestCase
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

    public function test_busca_por_parte_do_nome_retorna_alunos_ativos(): void
    {
        $secretaria = User::factory()->create();
        $secretaria->criarPermissoesPadrao();
        $secretaria->givePermissionTo(Permission::findByName('manager', User::$hierarquiaNs));

        $this->actingAs($secretaria)
            ->get('/busca/maria')
            ->assertOk()
            ->assertJsonFragment(['codpes' => 111111, 'nompes' => 'Maria Aparecida Ferreira Castro']);
    }

    public function test_alunos_do_curriculo_filtra_pela_habilitacao(): void
    {
        $alunos = Aluno::getAlunosCurriculo([
            'codcur' => 8080,
            'codhab' => 102,
            'dtainicrl' => '2026-01-01',
        ]);

        $this->assertSame([['codpes' => 22121963, 'nompes' => 'Loretta Santos Ricci']], $alunos);
    }
}
