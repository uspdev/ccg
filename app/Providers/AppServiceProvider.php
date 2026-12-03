<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Uspdev\Replicado\Graduacao;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // TEMPORÁRIO (Laravel 6 / PHP 7.4): o Laravel 6 converte qualquer aviso em exceção,
        // inclusive E_DEPRECATED. O uspdev/replicado 1.16.0 (última versão compatível com
        // Laravel 6) chama métodos não estáticos de forma estática em DB::fetch/fetchAll,
        // o que gera E_DEPRECATED no PHP 7.4 e quebraria todas as consultas.
        // Remover na etapa 4 da migração para o Laravel 13 (replicado atualizado).
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Adiciona suporte para MariaDB ao rodar migrations
        Schema::defaultStringLength(191);

        // Secretaria / Serviço de Graduação: permissão hierárquica "manager" do
        // senhaunica-socialite (SENHAUNICA_GERENTES). Admins (SENHAUNICA_ADMINS) também passam.
        Gate::define('secretaria', function (User $user) {
            return $user->can('manager');
        });

        // Aluno ativo de graduação na unidade
        Gate::define('alunos', function (User $user) {
            return (bool) Graduacao::verifica($user->codpes, config('ccg.codUnd'));
        });
    }
}
