<?php

namespace App\Livewire\Enfermeras;

use Livewire\Component;
use App\Models\Enfermera;

class Edit extends Component
{
    public $enfermera;
    public $licencia;

    public function mount($enfermera)
    {
        $this->enfermera = Enfermera::with('usuario')->findOrFail($enfermera);
        $this->licencia = $this->enfermera->licencia;
    }

    public function update()
    {
        $this->validate([
            'licencia' => 'required',
        ]);

        $this->enfermera->update([
            'licencia' => $this->licencia,
        ]);

        return redirect()->route('enfermeras.index');
    }

    public function render()
    {
        return view('livewire.enfermeras.edit')
            ->layout('layouts.app');
    }
}
