<?php

namespace App\Livewire\Recetas;
namespace App\Livewire\Recetas;

use Livewire\Component;
use App\Models\Receta;

class Index extends Component
{
    public $search = '';

    public function delete($id)
    {
        $receta = Receta::findOrFail($id);
        $receta->detalles()->delete();
        $receta->delete();

        session()->flash('message', 'Receta eliminada correctamente.');
    }

    public function render()
    {
        $recetas = Receta::whereHas('historial.cita.paciente.usuario', function ($q) {
            $q->where('nombre', 'like', "%{$this->search}%")
              ->orWhere('apellido', 'like', "%{$this->search}%");
        })->get();

        return view('livewire.recetas.index', compact('recetas'))
            ->layout('layouts.app');
    }
}
