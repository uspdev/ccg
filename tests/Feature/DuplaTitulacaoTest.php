<?php

namespace Tests\Feature;

use App\Ccg\Aluno;
use App\Models\Curriculo;
use App\Models\DisciplinasObrigatoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;
use Uspdev\Replicado\Replicado;

/**
 * Issue #207: alunos com dupla titulação (mais de uma habilitação ativa).
 *
 * No modo fake do replicado, o nº USP 111111 tem duas habilitações:
 * 9080/102 (Letras - Russo, ingresso 2000), pelo obterCursoAtivo, e
 * 8090/104 (Bacharelado em Geografia, ingresso 2018), pelo listarAtivos.
 */
class DuplaTitulacaoTest extends TestCase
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

    private function curriculo(int $codcur, int $codhab, string $ano): Curriculo
    {
        $curriculo = Curriculo::factory()->create([
            'codcur' => $codcur, 'codhab' => $codhab, 'dtainicrl' => "$ano-01-01",
            'numcredisoptelt' => 0, 'numtotcredisoptelt' => 0, 'numcredisoptliv' => 0, 'numtotcredisoptliv' => 0,
        ]);
        DisciplinasObrigatoria::factory()->create(['id_crl' => $curriculo->id, 'coddis' => "OBR$codhab"]);

        return $curriculo;
    }

    public function test_lista_todas_as_habilitacoes_ativas(): void
    {
        $this->curriculo(8090, 104, '2018');

        $habilitacoes = Aluno::listarHabilitacoesAtivas(111111);

        $this->assertCount(2, $habilitacoes);
        $this->assertSame([102, 104], array_column($habilitacoes, 'codhab'));
        $this->assertSame([false, true], array_column($habilitacoes, 'curriculo'));
        // nome do aluno vem do obterCursoAtivo em todas
        $this->assertSame(['Marina Domek', 'Marina Domek'], array_column($habilitacoes, 'nompes'));
    }

    public function test_sem_selecao_analisa_a_primeira_com_curriculo_cadastrado(): void
    {
        $this->curriculo(8090, 104, '2018');

        $this->actingAs($this->secretaria())
            ->get('/creditos/111111')
            ->assertOk()
            ->assertSee('Dupla titulação')
            ->assertSee('104 - Bacharelado em Geografia')
            ->assertSee('OBR104');
    }

    public function test_secretaria_escolhe_a_habilitacao(): void
    {
        $this->curriculo(9080, 102, '2000');
        $this->curriculo(8090, 104, '2018');

        $this->actingAs($this->secretaria())
            ->get('/creditos/111111?codcur=8090&codhab=104')
            ->assertOk()
            ->assertSee('OBR104')
            ->assertDontSee('OBR102');

        $this->actingAs($this->secretaria())
            ->get('/creditos/111111?codcur=9080&codhab=102')
            ->assertOk()
            ->assertSee('OBR102')
            ->assertDontSee('OBR104');
    }

    public function test_habilitacao_sem_curriculo_avisa_qual_habilitacao(): void
    {
        $this->curriculo(8090, 104, '2018');

        $this->actingAs($this->secretaria())
            ->get('/creditos/111111?codcur=9080&codhab=102')
            ->assertRedirect('/busca')
            ->assertSessionHas('alert-danger', fn ($msg) => str_contains($msg, 'habilitação 102 - Letras - Russo'));
    }

    public function test_analisar_a_partir_do_curriculo_leva_a_habilitacao_do_curriculo(): void
    {
        $curriculo = $this->curriculo(8080, 102, '2026');

        $this->actingAs($this->secretaria())
            ->get("/curriculos/{$curriculo->id}/alunos")
            ->assertOk()
            ->assertSee('/creditos/22121963?codcur=8080&codhab=102', false);
    }

    public function test_dispensas_voltam_para_a_habilitacao_do_curriculo(): void
    {
        $curriculo = $this->curriculo(8090, 104, '2018');

        $this->actingAs($this->secretaria())
            ->post('/dispensas', ['id_crl' => $curriculo->id, 'codpes' => 111111])
            ->assertRedirect('/creditos/111111?codcur=8090&codhab=104');
    }
}
