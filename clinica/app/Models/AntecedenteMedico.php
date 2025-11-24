<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntecedenteMedico extends Model
{
    protected $table = 'antecedentes_medicos';

    protected $fillable = [
        'paciente_id',
        'descripcion',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }
}
