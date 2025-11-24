<?php

namespace App\Livewire\Especialidades;

use Livewire\Component;
use App\Models\Especialidad;

class Index extends Component
{
    public $search = '';

    public function delete($id)
    {
        $especialidad = Especialidad::findOrFail($id);

        if ($especialidad->doctores()->count() > 0) {
            session()->flash('message', 'No se puede eliminar: tiene doctores asignados.');
            return;
        }

        $especialidad->delete();

        session()->flash('message', 'Especialidad eliminada correctamente.');
    }

    public function render()
    {
        $especialidades = Especialidad::where('nombre', 'like', "%{$this->search}%")->get();

        return view('livewire.especialidades.index', compact('especialidades'))
            ->layout('layouts.app');
    }
}
