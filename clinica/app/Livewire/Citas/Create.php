<?php

namespace App\Livewire\Citas;

use Livewire\Component;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Doctor;
use App\Models\Especialidad;

class Create extends Component
{
    public $paciente_id, $doctor_id, $especialidad_id;
    public $fecha, $hora, $motivo;

    public function save()
    {
        $this->validate([
            'paciente_id' => 'required',
            'doctor_id' => 'required',
            'especialidad_id' => 'required',
            'fecha' => 'required|date',
            'hora' => 'required',
        ]);

        Cita::create([
            'paciente_id' => $this->paciente_id,
            'doctor_id' => $this->doctor_id,
            'especialidad_id' => $this->especialidad_id,
            'fecha' => $this->fecha,
            'hora' => $this->hora,
            'motivo' => $this->motivo,
        ]);

        return redirect()->route('citas.index');
    }

    public function render()
    {
        return view('livewire.citas.create', [
            'pacientes' => Paciente::with('usuario')->get(),
            'doctores' => Doctor::with('usuario')->get(),
            'especialidades' => Especialidad::all(),
        ])->layout('layouts.app');
    }
}
