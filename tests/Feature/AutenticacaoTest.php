<?php

namespace Tests\Feature;

use Tests\TestCase;

class AutenticacaoTest extends TestCase
{
    /**
     * Rotas protegidas pelo middleware auth (HasMiddleware nos controllers)
     * redirecionam o visitante para o login.
     */
    public function test_visitante_e_redirecionado_para_o_login(): void
    {
        foreach (['/busca', '/creditos', '/curriculos', '/curriculos/create'] as $uri) {
            $this->get($uri)->assertRedirect(route('login'));
        }
    }

    public function test_home_e_publica(): void
    {
        $this->get('/')->assertOk();
    }
}
