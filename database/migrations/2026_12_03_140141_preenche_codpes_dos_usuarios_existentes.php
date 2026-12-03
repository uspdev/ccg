<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Até o Laravel 6 o ccg gravava o nº USP no próprio id do usuário.
     * O senhaunica-socialite 4.x localiza o usuário pela coluna codpes
     * (criada em update_senhaunica_users_table), então copiamos o id para ela.
     */
    public function up(): void
    {
        DB::table('users')
            ->whereNull('codpes')
            ->orWhere('codpes', 0)
            ->update(['codpes' => DB::raw('id')]);
    }

    public function down(): void
    {
        // Mantém os dados: a coluna codpes não é removida pelas migrations do senhaunica.
    }
};
