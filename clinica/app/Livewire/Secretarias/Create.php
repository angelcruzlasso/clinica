<?php

namespace App\Livewire\Secretarias;

use Livewire\Component;
use App\Models\Secretaria;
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

        // Crear usuario
        $usuario = Usuario::create([
            'username' => strtolower($this->nombre) . rand(100, 999),
            'password' => Hash::make('secret123'),
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'edad' => $this->edad,
            'fecha_nac' => $this->fecha_nac,
            'role_id' => 4, // Secretaria
        ]);

        Secretaria::create([
            'licencia' => $this->licencia,
            'usuario_id' => $usuario->id,
        ]);

        return redirect()->route('secretarias.index');
    }

    public function render()
    {
        return view('livewire.secretarias.create')
            ->layout('layouts.app');
    }
}
