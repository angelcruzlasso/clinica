<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialMedico extends Model
{
    protected $table = 'historial_medico';

    protected $fillable = [
        'cita_id',
        'diagnostico',
        'observaciones',
    ];

    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }

    public function receta()
    {
        return $this->hasOne(Receta::class);
    }
}
