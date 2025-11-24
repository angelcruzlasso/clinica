<?php

namespace App\Livewire\Pacientes;

use Livewire\Component;
use App\Models\Paciente;

class Index extends Component
{
    public $search = '';

    public function delete($id)
    {
        $paciente = Paciente::findOrFail($id);
        $paciente->delete();

        session()->flash('message', 'Paciente eliminado correctamente.');
    }

    public function render()
    {
        $pacientes = Paciente::whereHas('usuario', function ($q) {
            $q->where('nombre', 'like', "%{$this->search}%")
              ->orWhere('apellido', 'like', "%{$this->search}%");
        })->get();

        return view('livewire.pacientes.index', compact('pacientes'))
            ->layout('layouts.app');
    }
}
