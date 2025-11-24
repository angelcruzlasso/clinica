<?php

namespace App\Livewire\Historial;

use Livewire\Component;
use App\Models\HistorialMedico;
use App\Models\Cita;

class Edit extends Component
{
    public $historial;
    public $cita_id;
    public $diagnostico;
    public $tratamiento;
    public $notas;

    public function mount($historial)
    {
        $this->historial = HistorialMedico::findOrFail($historial);

        $this->cita_id = $this->historial->cita_id;
        $this->diagnostico = $this->historial->diagnostico;
        $this->tratamiento = $this->historial->tratamiento;
        $this->notas = $this->historial->notas;
    }

    public function update()
    {
        $this->validate([
            'cita_id' => 'required',
            'diagnostico' => 'required',
        ]);

        $this->historial->update([
            'cita_id' => $this->cita_id,
            'diagnostico' => $this->diagnostico,
            'tratamiento' => $this->tratamiento,
            'notas' => $this->notas,
        ]);

        return redirect()->route('historial.index');
    }

    public function render()
    {
        return view('livewire.historial.edit', [
            'citas' => Cita::with(['paciente.usuario', 'doctor.usuario'])->get(),
        ])->layout('layouts.app');
    }
}
