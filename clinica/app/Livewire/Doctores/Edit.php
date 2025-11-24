<?php

namespace App\Livewire\Doctores;

use Livewire\Component;
use App\Models\Doctor;
use App\Models\Especialidad;

class Edit extends Component
{
    public $doctor;
    public $licencia;
    public $especialidades = [];

    public function mount($doctor)
    {
        $this->doctor = Doctor::findOrFail($doctor);
        $this->licencia = $this->doctor->licencia;
        $this->especialidades = $this->doctor->especialidades->pluck('id')->toArray();
    }

    public function update()
    {
        $this->doctor->update([
            'licencia' => $this->licencia,
        ]);

        $this->doctor->especialidades()->sync($this->especialidades);

        return redirect()->route('doctores.index');
    }

    public function render()
    {
        return view('livewire.doctores.edit', [
            'listaEspecialidades' => Especialidad::all()
        ])->layout('layouts.app');
    }
}
