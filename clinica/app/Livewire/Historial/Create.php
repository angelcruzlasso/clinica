<?php

namespace App\Livewire\Historial;

use Livewire\Component;
use App\Models\HistorialMedico;
use App\Models\Cita;

class Create extends Component
{
    public $cita_id;
    public $diagnostico;
    public $tratamiento;
    public $notas;

    public function save()
    {
        $this->validate([
            'cita_id' => 'required',
            'diagnostico' => 'required',
        ]);

        HistorialMedico::create([
            'cita_id' => $this->cita_id,
            'diagnostico' => $this->diagnostico,
            'tratamiento' => $this->tratamiento,
            'notas' => $this->notas,
        ]);

        return redirect()->route('historial.index');
    }

    public function render()
    {
        return view('livewire.historial.create', [
            'citas' => Cita::with(['paciente.usuario', 'doctor.usuario'])->get(),
        ])->layout('layouts.app');
    }
}
