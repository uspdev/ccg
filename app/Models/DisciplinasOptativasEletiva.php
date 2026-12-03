<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplinasOptativasEletiva extends Model
{
    use HasFactory;

    protected $table = 'DisciplinasOptativasEletivas';

    public function curriculo()
    {
        return $this->belongsTo(Curriculo::class);
    }
}
