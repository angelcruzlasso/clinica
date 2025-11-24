<?php

namespace App\Livewire\Enfermeras;

use Livewire\Component;
use App\Models\Enfermera;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class Create extends Component
{
    public $nombre, $apellido, $edad, $fecha_nac;
    public $licencia;

    public function save()
    {
        $this->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'edad' => 'required|numeric',
            'fecha_nac' => 'required|date',
            'licencia' => 'required',
        ]);

        $usuario = Usuario::create([
            'username' => strtolower($this->nombre) . rand(100, 999),
            'password' => Hash::make('enf123'),
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'edad' => $this->edad,
            'fecha_nac' => $this->fecha_nac,
            'role_id' => 3, // ENFERMERA
        ]);

        Enfermera::create([
            'licencia' => $this->licencia,
            'usuario_id' => $usuario->id,
        ]);

        return redirect()->route('enfermeras.index');
    }

    public function render()
    {
        return view('livewire.enfermeras.create')
            ->layout('layouts.app');
    }
}

