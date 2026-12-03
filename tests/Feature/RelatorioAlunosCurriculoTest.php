<?php

namespace Tests\Feature;

use App\Ccg\Aluno;
use App\Models\Curriculo;
use App\Models\DisciplinasObrigatoria;
use App\Models\User;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;
use Uspdev\Replicado\Replicado;

/**
 * Issue #188: PDF com a situação de todos os alunos de um currículo.
 *
 * Usa o modo fake do uspdev/replicado; no currículo 8080/102 de 2026 há um aluno (22121963).
 */
class RelatorioAlunosCurriculoTest extends TestCase
{
    use RefreshDatabase;

    private Curriculo $curriculo;

    protected function setUp(): void
    {
        parent::setUp();
        Replicado::setConfig(['fake' => true]);

        $this->curriculo = Curriculo::factory()->create([
            'codcur' => 8080,
            'codhab' => 102,
            'dtainicrl' => '2026-01-01',
            'numcredisoptelt' => 4,
            'numtotcredisoptelt' => 4,
            'numcredisoptliv' => 0,
            'numtotcredisoptliv' => 0,
        ]);
        DisciplinasObrigatoria::factory()->create(['id_crl' => $this->curriculo->id, 'coddis' => 'ZZZ9999']);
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

    public function test_analise_do_aluno_aponta_o_que_falta(): void
    {
        $analise = Aluno::analisarCurriculo(22121963, Aluno::dadosCurriculo($this->curriculo));

        $this->assertContains('ZZZ9999', $analise['disciplinasObrigatoriasFaltam']);
        $this->assertSame([], $analise['disciplinasLicenciaturasFaltam']);
        $this->assertArrayHasKey('disciplinasObrigatoriasEquivalentesFaltam', $analise);
    }

    public function test_secretaria_gera_o_pdf_com_resumo_e_analise_de_cada_aluno(): void
    {
        SnappyPdf::fake();

        $this->actingAs($this->secretaria())
            ->get("/curriculos/{$this->curriculo->id}/alunos/pdf")
            ->assertOk();

        SnappyPdf::assertViewIs('curriculos.alunos-pdf');
        SnappyPdf::assertSee('Situação dos alunos do currículo');
        // dados acadêmicos vêm do obterCursoAtivo fake, que sempre devolve a mesma pessoa
        SnappyPdf::assertSee('Marina Domek');
        SnappyPdf::assertSee('ZZZ9999');
        SnappyPdf::assertSee('Análise de Currículo');

    }

    public function test_pdf_individual_do_aluno_continua_funcionando(): void
    {
        // O curso fake do aluno é 9080/102, com ingresso em 2000
        $curriculo = Curriculo::factory()->create(['codcur' => 9080, 'codhab' => 102, 'dtainicrl' => '2000-01-01']);
        DisciplinasObrigatoria::factory()->create(['id_crl' => $curriculo->id, 'coddis' => 'ZZZ9999']);
        SnappyPdf::fake();

        $this->actingAs($this->secretaria())
            ->get('/creditos/111111/pdf')
            ->assertOk();

        SnappyPdf::assertViewIs('aluno.pdf');
        SnappyPdf::assertSee('Análise de Currículo');
        SnappyPdf::assertSee('ZZZ9999');

    }

    public function test_pdf_real_e_gerado(): void
    {
        $response = $this->actingAs($this->secretaria())
            ->get("/curriculos/{$this->curriculo->id}/alunos/pdf")
            ->assertOk()
            ->assertDownload('ccg-curriculo-8080-102-2026.pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_aba_alunos_mostra_o_botao_do_pdf(): void
    {
        $this->actingAs($this->secretaria())
            ->get("/curriculos/{$this->curriculo->id}/alunos")
            ->assertOk()
            ->assertSee("/curriculos/{$this->curriculo->id}/alunos/pdf", false);
    }

    public function test_quem_nao_e_secretaria_nao_gera_o_pdf(): void
    {
        $user = User::factory()->create();
        $user->criarPermissoesPadrao();

        $this->actingAs($user)
            ->get("/curriculos/{$this->curriculo->id}/alunos/pdf")
            ->assertForbidden();
    }
}
