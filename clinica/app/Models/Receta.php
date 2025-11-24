<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    protected $table = 'receta';

    protected $fillable = [
        'historial_medico_id',
        'fecha',
    ];

    public function historial()
    {
        return $this->belongsTo(HistorialMedico::class, 'historial_medico_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleReceta::class);
    }
}
