<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    protected $table = 'especialidad';

    protected $fillable = ['nombre'];

    public function doctores()
    {
        return $this->belongsToMany(Doctor::class, 'doctor_especialidad');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}
