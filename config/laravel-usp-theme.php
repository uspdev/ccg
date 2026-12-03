<?php

// Menu da aplicação (barra horizontal). A Home é o link do nome do sistema.
// 'can' usa os gates definidos em App\Providers\AppServiceProvider.
$menu = [
    [
        'text' => '<i class="fas fa-credit-card"></i> Meus créditos',
        'url' => 'creditos',
        'can' => 'alunos',
    ],
    [
        'text' => '<i class="fas fa-search"></i> Busca',
        'url' => 'busca',
        'can' => 'secretaria',
    ],
    [
        'text' => '<i class="fas fa-list"></i> Currículos',
        'url' => 'curriculos',
        'can' => 'secretaria',
    ],
];

$right_menu = [
    // botões do senhaunica-socialite (gerenciar usuários e assumir identidade), visíveis para admins
    [
        'key' => 'senhaunica-socialite',
    ],
    // laravel-tools (app, bibliotecas, logs e backup do banco), visível para admins
    [
        'key' => 'laravel-tools',
    ],
];

return [
    // valor default para a tag title, dentro da section title.
    // valor pode ser substituido pela aplicação.
    'title' => config('app.name'),

    // USP_THEME_SKIN deve ser colocado no .env da aplicação
    'skin' => env('USP_THEME_SKIN', 'uspdev'),

    // chave da sessão. Troque em caso de colisão com outra variável de sessão.
    'session_key' => 'laravel-usp-theme',

    // usado na tag base, permite usar caminhos relativos nos menus e demais elementos html
    // na versão 1 era dashboard_url
    'app_url' => config('app.url'),

    // login e logout
    'logout_method' => 'POST',
    'logout_url' => 'logout',
    'login_url' => 'login',

    // menus
    'menu' => $menu,
    'right_menu' => $right_menu,

    // mensagens flash - https://uspdev.github.io/laravel#31-mensagens-flash
    // desativado: o ccg usa resources/views/flash.blade.php (chaves alert-*)
    'mensagensFlash' => false,

    // container ou container-fluid
    'container' => 'container-fluid',

];
