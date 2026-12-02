<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Adiciona suporte para MariaDB ao rodar migrations
        Schema::defaultStringLength(191);
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // TEMPORÁRIO (Laravel 6 / PHP 7.4): o Laravel 6 converte qualquer aviso em exceção,
        // inclusive E_DEPRECATED. O uspdev/replicado 1.16.0 (última versão compatível com
        // Laravel 6) chama métodos não estáticos de forma estática em DB::fetch/fetchAll,
        // o que gera E_DEPRECATED no PHP 7.4 e quebraria todas as consultas.
        // Remover ao migrar para Laravel/PHP atuais (o próprio Laravel >= 9 já só registra
        // deprecations em log) e atualizar o replicado.
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
    }
}
