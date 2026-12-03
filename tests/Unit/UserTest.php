<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

class UserTest extends TestCase
{
    /**
     * O atributo codpes (lido pelo laravel-usp-theme) é o id do usuário como inteiro.
     *
     * @return void
     */
    public function test_codpes_retorna_id_como_inteiro()
    {
        $user = new User;
        $user->id = '1234567';

        $this->assertSame(1234567, $user->codpes);
    }
}
