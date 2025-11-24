<?php

namespace App\Livewire\Historial;

use Livewire\Component;
use App\Models\HistorialMedico;

class Index extends Component
{
    public $search = '';

    public function render()
    {
        $historiales = HistorialMedico::with(['cita.paciente.usuario', 'cita.doctor.usuario'])
            ->where('diagnostico', 'like', "%{$this->search}%")
            ->orWhere('tratamiento', 'like', "%{$this->search}%")
            ->get();

        return view('livewire.historial.index', compact('historiales'))
            ->layout('layouts.app');
    }
}
