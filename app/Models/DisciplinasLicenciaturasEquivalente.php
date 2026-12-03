<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplinasLicenciaturasEquivalente extends Model
{
    use HasFactory;

    protected $table = 'DisciplinasLicenciaturasEquivalentes';

    public function disciplinasLicenciaturas()
    {
        return $this->belongsTo(DisciplinasLicenciatura::class);
    }
}
