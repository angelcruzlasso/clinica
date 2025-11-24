<?php

namespace App\Livewire\Pacientes;

use Livewire\Component;
use App\Models\Paciente;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class Create extends Component
{
    public $nombre, $apellido, $edad, $fecha_nac;
    public $telefono, $direccion;

    public function save()
    {
        $this->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'edad' => 'required|numeric',
            'fecha_nac' => 'required|date',
        ]);

        $usuario = Usuario::create([
            'username' => strtolower($this->nombre) . rand(100, 999),
            'password' => Hash::make('123456'),
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'edad' => $this->edad,
            'fecha_nac' => $this->fecha_nac,
            'role_id' => 5, // Paciente
        ]);

        Paciente::create([
            'telefono' => $this->telefono,
            'direccion' => $this->direccion,
            'usuario_id' => $usuario->id
        ]);

        return redirect()->route('pacientes.index');
    }

    public function render()
    {
        return view('livewire.pacientes.create')
            ->layout('layouts.app');
    }
}
