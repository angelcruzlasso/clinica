<?php

namespace App\Livewire\Alergias;

use Livewire\Component;
use App\Models\Alergia;

class Edit extends Component
{
    public $alergia;
    public $nombre;
    public $descripcion;

    public function mount($alergia)
    {
        $this->alergia = Alergia::findOrFail($alergia);
        $this->nombre = $this->alergia->nombre;
        $this->descripcion = $this->alergia->descripcion;
    }

    public function update()
    {
        $this->validate([
            'nombre' => 'required',
        ]);

        $this->alergia->update([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
        ]);

        return redirect()->route('alergias.index');
    }

    public function render()
    {
        return view('livewire.alergias.edit')
                ->layout('layouts.app');
    }
}
