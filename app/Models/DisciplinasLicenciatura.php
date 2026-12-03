<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplinasLicenciatura extends Model
{
    use HasFactory;

    protected $table = 'DisciplinasLicenciaturas';

    public function curriculo()
    {
        return $this->belongsTo(Curriculo::class);
    }

    public function disciplinasLicenciaturasEquivalentes()
    {
        return $this->hasMany(DisciplinasLicenciaturasEquivalente::class, 'id', 'id_dis_lic');
    }
}
