<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorEspecialidad extends Model
{
    protected $table = 'doctor_especialidad';

    protected $fillable = [
        'doctor_id',
        'especialidad_id',
    ];
}
