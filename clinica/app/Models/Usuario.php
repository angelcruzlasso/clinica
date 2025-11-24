<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $fillable = [
        'username',
        'password',
        'nombre',
        'apellido',
        'edad',
        'fecha_nac',
        'role_id',
    ];

    protected $hidden = ['password'];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function paciente()
    {
        return $this->hasOne(Paciente::class);
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }

    public function enfermera()
    {
        return $this->hasOne(Enfermera::class);
    }

    public function secretaria()
    {
        return $this->hasOne(Secretaria::class);
    }
}
