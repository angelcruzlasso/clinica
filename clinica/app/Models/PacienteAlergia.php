<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PacienteAlergia extends Model
{
    protected $table = 'paciente_alergia';

    protected $fillable = [
        'paciente_id',
        'alergia_id',
    ];
}
