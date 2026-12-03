<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curriculo extends Model
{
    use HasFactory;

    protected $table = 'Curriculos';

    public function disciplinasObrigatorias()
    {
        return $this->hasMany(DisciplinasObrigatoria::class, 'id', 'id_crl');
    }

    public function disciplinasOptativasEletivas()
    {
        return $this->hasMany(DisciplinasOptativasEletiva::class, 'id', 'id_crl');
    }

    public function disciplinasLicenciaturas()
    {
        return $this->hasMany(DisciplinasLicenciatura::class, 'id', 'id_crl');
    }

    public function alunosObservacoes()
    {
        return $this->hasMany(AlunosObservacoes::class, 'id', 'id_crl');
    }

    public function alunosDispensas()
    {
        return $this->hasMany(AlunosDispensas::class, 'id', 'id_crl');
    }
}
