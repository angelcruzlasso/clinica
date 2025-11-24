<?php

namespace App\Livewire\Alergias;

use Livewire\Component;
use App\Models\Alergia;

class Index extends Component
{
    public $search = '';

    public function delete($id)
    {
        $alergia = Alergia::findOrFail($id);

        // Verificar si está asociada a algún paciente
        if ($alergia->pacientes()->count() > 0) {
            session()->flash('message', 'No se puede eliminar: está asociada a pacientes.');
            return;
        }

        $alergia->delete();

        session()->flash('message', 'Alergia eliminada correctamente.');
    }

    public function render()
    {
        $alergias = Alergia::where('nombre', 'like', "%{$this->search}%")->get();

        return view('livewire.alergias.index', compact('alergias'))
                ->layout('layouts.app');
    }
}
