<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = [
        'telefono',
        'direccion',
        'usuario_id',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    public function alergias()
    {
        return $this->belongsToMany(Alergia::class, 'paciente_alergia');
    }

    public function antecedentesMedicos()
    {
        return $this->hasMany(AntecedenteMedico::class);
    }
}
