<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Uspdev\SenhaunicaSocialite\Events\SenhaunicaUsuarioLogado;

/**
 * Após o login pela Senha Única, mantém conectados apenas a secretaria do
 * Serviço de Graduação (gate secretaria) e os alunos ativos de graduação da
 * unidade (gate alunos). Os demais são deslogados com a mensagem de acesso restrito.
 */
class RestringeAcessoAoCcg
{
    public const MENSAGEM = 'Acesso restrito a secretaria do Serviço de Graduação e alunos ativos de Graduação desta unidade.';

    public function handle(SenhaunicaUsuarioLogado $event): void
    {
        if (Gate::forUser($event->user)->any(['secretaria', 'alunos'])) {
            return;
        }

        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        session()->flash('alert-danger', self::MENSAGEM);
    }
}
