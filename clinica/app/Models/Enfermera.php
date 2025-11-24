<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enfermera extends Model
{
    protected $fillable = [
        'licencia',
        'usuario_id',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}
