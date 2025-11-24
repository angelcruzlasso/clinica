<?php

namespace App\Livewire\Secretarias;

use Livewire\Component;
use App\Models\Secretaria;

class Index extends Component
{
    public $search = '';

    public function delete($id)
    {
        $secretaria = Secretaria::findOrFail($id);

        // Eliminar usuario asociado
        $secretaria->usuario()->delete();

        // Eliminar secretaria
        $secretaria->delete();

        session()->flash('message', 'Secretaria eliminada correctamente.');
    }

    public function render()
    {
        $secretarias = Secretaria::whereHas('usuario', function ($q) {
            $q->where('nombre', 'like', "%{$this->search}%")
              ->orWhere('apellido', 'like', "%{$this->search}%");
        })->get();

        return view('livewire.secretarias.index', compact('secretarias'))
            ->layout('layouts.app');
    }
}
