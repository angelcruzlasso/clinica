<?php

namespace App\Livewire\Alergias;

use Livewire\Component;
use App\Models\Alergia;

class Create extends Component
{
    public $nombre;
    public $descripcion;

    public function save()
    {
        $this->validate([
            'nombre' => 'required',
        ]);

        Alergia::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
        ]);

        return redirect()->route('alergias.index');
    }

    public function render()
    {
        return view('livewire.alergias.create')
                ->layout('layouts.app');
    }
}
