<?php

namespace App\Livewire\Doctores;

use Livewire\Component;
use App\Models\Doctor;
use App\Models\Usuario;
use App\Models\Especialidad;
use Illuminate\Support\Facades\Hash;

class Create extends Component
{
    public $nombre, $apellido, $edad, $fecha_nac;
    public $licencia;
    public $especialidades = [];

    public function save()
    {
        $this->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'edad' => 'required|numeric',
            'fecha_nac' => 'required|date',
            'licencia' => 'required',
        ]);

        // Crear usuario asociado
        $usuario = Usuario::create([
            'username' => strtolower($this->nombre) . rand(100, 999),
            'password' => Hash::make('doctor123'),
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'edad' => $this->edad,
            'fecha_nac' => $this->fecha_nac,
            'role_id' => 2, // Doctor
        ]);

        // Crear doctor
        $doctor = Doctor::create([
            'licencia' => $this->licencia,
            'usuario_id' => $usuario->id
        ]);

        // Asignar especialidades
        $doctor->especialidades()->sync($this->especialidades);

        return redirect()->route('doctores.index');
    }

    public function render()
    {
        return view('livewire.doctores.create', [
            'listaEspecialidades' => Especialidad::all()
        ])->layout('layouts.app');
    }
}
