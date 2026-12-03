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
        //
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
