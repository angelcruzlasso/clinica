<?php

namespace App\Livewire\Pacientes;

use Livewire\Component;
use App\Models\Paciente;

class Edit extends Component
{
    public $paciente;
    public $telefono, $direccion;

    public function mount($paciente)
    {
        $this->paciente = Paciente::findOrFail($paciente);
        $this->telefono = $this->paciente->telefono;
        $this->direccion = $this->paciente->direccion;
    }

    public function update()
    {
        $this->paciente->update([
            'telefono' => $this->telefono,
            'direccion' => $this->direccion,
        ]);

        return redirect()->route('pacientes.index');
    }

    public function render()
    {
        return view('livewire.pacientes.edit')
            ->layout('layouts.app');
    }
}
