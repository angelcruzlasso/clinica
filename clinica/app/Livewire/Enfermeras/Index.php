<?php

namespace App\Livewire\Enfermeras;

use Livewire\Component;
use App\Models\Enfermera;

class Index extends Component
{
    public $search = '';

    public function delete($id)
    {
        $enfermera = Enfermera::findOrFail($id);

        // eliminar usuario asociado
        $enfermera->usuario()->delete();

        // eliminar enfermera
        $enfermera->delete();

        session()->flash('message', 'Enfermera eliminada correctamente.');
    }

    public function render()
    {
        $enfermeras = Enfermera::whereHas('usuario', function ($q) {
            $q->where('nombre', 'like', "%{$this->search}%")
              ->orWhere('apellido', 'like', "%{$this->search}%");
        })->get();

        return view('livewire.enfermeras.index', compact('enfermeras'))
            ->layout('layouts.app');
    }
}

