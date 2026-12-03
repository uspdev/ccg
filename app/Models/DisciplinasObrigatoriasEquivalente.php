<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplinasObrigatoriasEquivalente extends Model
{
    use HasFactory;

    protected $table = 'DisciplinasObrigatoriasEquivalentes';

    public function disciplinasObrigatorias()
    {
        return $this->belongsTo(DisciplinasObrigatoria::class);
    }
}
