<?php

namespace Tests\Feature;

use App\Listeners\RestringeAcessoAoCcg;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Laravel\Socialite\Two\User as SocialiteUser;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;
use Uspdev\SenhaunicaSocialite\Events\SenhaunicaUsuarioLogado;

class SenhaunicaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Evita consultar o replicado: nos testes ninguém é aluno ativo
        Gate::define('alunos', fn (User $user) => false);
    }

    private function criarUsuario(?string $permissao = null): User
    {
        $user = User::factory()->create();
        $user->criarPermissoesPadrao();

        if ($permissao) {
            $user->givePermissionTo(Permission::findByName($permissao, User::$hierarquiaNs));
        }

        return $user;
    }

    private function dispararLogin(User $user): void
    {
        Auth::login($user);
        event(new SenhaunicaUsuarioLogado($user, (new SocialiteUser)->map(['codpes' => $user->codpes]), 'senhaunica'));
    }

    public function test_model_user_usa_a_trait_do_senhaunica(): void
    {
        $this->assertContains(
            'Uspdev\SenhaunicaSocialite\Traits\HasSenhaunica',
            array_keys((new \ReflectionClass(User::class))->getTraits())
        );
    }

    public function test_gerente_e_admin_sao_secretaria(): void
    {
        $this->assertTrue(Gate::forUser($this->criarUsuario('manager'))->allows('secretaria'));
        $this->assertTrue(Gate::forUser($this->criarUsuario('admin'))->allows('secretaria'));
        $this->assertFalse(Gate::forUser($this->criarUsuario('user'))->allows('secretaria'));
    }

    public function test_login_de_quem_nao_e_secretaria_nem_aluno_e_desfeito(): void
    {
        $this->dispararLogin($this->criarUsuario('user'));

        $this->assertGuest();
        $this->assertSame(RestringeAcessoAoCcg::MENSAGEM, session('alert-danger'));
    }

    public function test_login_da_secretaria_e_mantido(): void
    {
        $user = $this->criarUsuario('manager');

        $this->dispararLogin($user);

        $this->assertAuthenticatedAs($user);
    }

    public function test_rotas_da_secretaria_barram_quem_nao_e_secretaria(): void
    {
        $this->actingAs($this->criarUsuario('user'));

        foreach (['/busca', '/curriculos', '/curriculos/create', '/busca/fulano'] as $uri) {
            $this->get($uri)->assertForbidden();
        }
        $this->post('/dispensas')->assertForbidden();
    }

    public function test_secretaria_acessa_a_busca(): void
    {
        $this->actingAs($this->criarUsuario('manager'))
            ->get('/busca')
            ->assertOk();
    }
}
