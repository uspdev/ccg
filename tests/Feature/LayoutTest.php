<?php

namespace Tests\Feature;

use Tests\TestCase;

class LayoutTest extends TestCase
{
    /**
     * A página inicial usa o laravel-usp-theme e não o adminlte.
     *
     * @return void
     */
    public function test_home_usa_laravel_usp_theme()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('vendor/laravel-usp-theme');
        $response->assertDontSee('vendor/adminlte');
    }

    /**
     * Visitante vê o link de login e não vê itens de menu restritos.
     *
     * @return void
     */
    public function test_home_visitante_sem_menu_restrito()
    {
        $response = $this->get('/');

        $response->assertSee('Não autenticado');
        $response->assertSee('href="login"', false);
        $response->assertDontSee('href="curriculos"', false);
        $response->assertDontSee('href="busca"', false);
        $response->assertDontSee('href="creditos"', false);
    }
}
