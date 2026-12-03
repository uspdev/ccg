<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplinasObrigatoria extends Model
{
    use HasFactory;

    protected $table = 'DisciplinasObrigatorias';

    public function curriculo()
    {
        return $this->belongsTo(Curriculo::class);
    }

    public function disciplinasObrigatoriasEquivalentes()
    {
        return $this->hasMany(DisciplinasObrigatoriasEquivalente::class, 'id', 'id_dis_obr');
    }
}
