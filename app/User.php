<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * Nº USP do usuário (no ccg a chave primária "id" é o codpes).
     * Usado pelo laravel-usp-theme, que lê Auth::user()->codpes.
     *
     * @return int
     */
    public function getCodpesAttribute()
    {
        return (int) $this->id;
    }
}
