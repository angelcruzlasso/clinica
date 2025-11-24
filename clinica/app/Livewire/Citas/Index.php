<?php

namespace App\Livewire\Citas;

use Livewire\Component;
use App\Models\Cita;

class Index extends Component
{
    public $search = '';

    public function delete($id)
    {
        $cita = Cita::findOrFail($id);
        $cita->delete();

        session()->flash('message', 'Cita eliminada correctamente.');
    }

    public function render()
    {
        $citas = Cita::whereHas('paciente.usuario', function ($q) {
            $q->where('nombre', 'like', "%{$this->search}%")
              ->orWhere('apellido', 'like', "%{$this->search}%");
        })->get();

        return view('livewire.citas.index', compact('citas'))
            ->layout('layouts.app');
    }
}
