<?php

namespace App\Livewire\Especialidades;

use Livewire\Component;
use App\Models\Especialidad;

class Edit extends Component
{
    public $especialidad;
    public $nombre;
    public $descripcion;

    public function mount($especialidad)
    {
        $this->especialidad = Especialidad::findOrFail($especialidad);
        $this->nombre = $this->especialidad->nombre;
        $this->descripcion = $this->especialidad->descripcion;
    }

    public function update()
    {
        $this->validate([
            'nombre' => 'required',
        ]);

        $this->especialidad->update([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
        ]);

        return redirect()->route('especialidades.index');
    }

    public function render()
    {
        return view('livewire.especialidades.edit')
            ->layout('layouts.app');
    }
}
