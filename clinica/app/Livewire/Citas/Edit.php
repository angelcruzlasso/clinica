<?php

namespace App\Livewire\Citas;

use Livewire\Component;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Doctor;
use App\Models\Especialidad;

class Edit extends Component
{
    public $cita;
    public $paciente_id, $doctor_id, $especialidad_id;
    public $fecha, $hora, $motivo;

    public function mount($cita)
    {
        $this->cita = Cita::findOrFail($cita);

        $this->paciente_id = $this->cita->paciente_id;
        $this->doctor_id = $this->cita->doctor_id;
        $this->especialidad_id = $this->cita->especialidad_id;
        $this->fecha = $this->cita->fecha;
        $this->hora = $this->cita->hora;
        $this->motivo = $this->cita->motivo;
    }

    public function update()
    {
        $this->validate([
            'paciente_id' => 'required',
            'doctor_id' => 'required',
            'especialidad_id' => 'required',
            'fecha' => 'required',
            'hora' => 'required',
        ]);

        $this->cita->update([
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
        return view('livewire.citas.edit', [
            'pacientes' => Paciente::with('usuario')->get(),
            'doctores' => Doctor::with('usuario')->get(),
            'especialidades' => Especialidad::all(),
        ])->layout('layouts.app');
    }
}
