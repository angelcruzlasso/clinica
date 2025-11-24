<?php
namespace App\Livewire\Especialidades;

use Livewire\Component;
use App\Models\Especialidad;

class Create extends Component
{
    public $nombre;
    public $descripcion;

    public function save()
    {
        $this->validate([
            'nombre' => 'required',
        ]);

        Especialidad::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
        ]);

        return redirect()->route('especialidades.index');
    }

    public function render()
    {
        return view('livewire.especialidades.create')
            ->layout('layouts.app');
    }
}
