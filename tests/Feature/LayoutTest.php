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
    public function testHomeUsaLaravelUspTheme()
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
    public function testHomeVisitanteSemMenuRestrito()
    {
        $response = $this->get('/');

        $response->assertSee('Não autenticado');
        $response->assertSee('href="login"');
        $response->assertDontSee('href="curriculos"');
        $response->assertDontSee('href="busca"');
        $response->assertDontSee('href="creditos"');
    }
}
