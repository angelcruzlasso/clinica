<?php

namespace App\Livewire\Recetas;

use Livewire\Component;
use App\Models\Receta;
use App\Models\HistorialMedico;
use App\Models\DetalleReceta;

class Create extends Component
{
    public $historial_id;
    public $fecha;
    public $medicamentos = [];

    public function addMedicamento()
    {
        $this->medicamentos[] = [
            'medicamento' => '',
            'dosis' => '',
            'frecuencia' => '',
            'duracion' => '',
        ];
    }

    public function removeMedicamento($index)
    {
        unset($this->medicamentos[$index]);
        $this->medicamentos = array_values($this->medicamentos);
    }

    public function save()
    {
        $this->validate([
            'historial_id' => 'required',
            'fecha' => 'required',
        ]);

        $receta = Receta::create([
            'historial_medico_id' => $this->historial_id,
            'fecha' => $this->fecha,
        ]);

        foreach ($this->medicamentos as $item) {
            DetalleReceta::create([
                'receta_id' => $receta->id,
                'medicamento' => $item['medicamento'],
                'dosis' => $item['dosis'],
                'frecuencia' => $item['frecuencia'],
                'duracion' => $item['duracion'],
            ]);
        }

        return redirect()->route('recetas.index');
    }

    public function render()
    {
        return view('livewire.recetas.create', [
            'historiales' => HistorialMedico::with('cita.paciente.usuario')->get(),
        ])->layout('layouts.app');
    }
}
