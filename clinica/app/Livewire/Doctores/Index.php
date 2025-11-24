<?php

namespace App\Livewire\Doctores;

use Livewire\Component;
use App\Models\Doctor;

class Index extends Component
{
    public $search = '';

    public function delete($id)
    {
        $doctor = Doctor::findOrFail($id);

        // Eliminar el usuario asociado
        $doctor->usuario()->delete();

        // Eliminar doctor como tal
        $doctor->delete();

        session()->flash('message', 'Doctor eliminado correctamente.');
    }

    public function render()
    {
        $doctores = Doctor::whereHas('usuario', function ($q) {
            $q->where('nombre', 'like', "%{$this->search}%")
              ->orWhere('apellido', 'like', "%{$this->search}%");
        })->get();

        return view('livewire.doctores.index', compact('doctores'))
            ->layout('layouts.app');
    }
}
