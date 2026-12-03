<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

/**
 * O uspdev/laravel-tools registra as rotas em /laravel-tools com o middleware can:admin.
 */
class LaravelToolsTest extends TestCase
{
    use RefreshDatabase;

    private function usuarioCom(string $permissao): User
    {
        $user = User::factory()->create();
        $user->criarPermissoesPadrao();
        $user->givePermissionTo(Permission::findByName($permissao, User::$hierarquiaNs));

        return $user;
    }

    public function test_admin_acessa_o_laravel_tools(): void
    {
        $this->actingAs($this->usuarioCom('admin'))
            ->get('/laravel-tools/app')
            ->assertOk();
    }

    public function test_secretaria_nao_acessa_o_laravel_tools(): void
    {
        $this->actingAs($this->usuarioCom('manager'))
            ->get('/laravel-tools/app')
            ->assertForbidden();
    }

    public function test_visitante_nao_acessa_o_laravel_tools(): void
    {
        $this->get('/laravel-tools/app')->assertForbidden();
    }
}
