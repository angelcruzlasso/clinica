<?php

namespace App\Livewire\Recetas;

use Livewire\Component;
use App\Models\Receta;
use App\Models\HistorialMedico;
use App\Models\DetalleReceta;

class Edit extends Component
{
    public $receta;
    public $fecha;
    public $medicamentos = [];

    public function mount($receta)
    {
        $this->receta = Receta::with('detalles')->findOrFail($receta);

        $this->fecha = $this->receta->fecha;

        foreach ($this->receta->detalles as $d) {
            $this->medicamentos[] = [
                'id' => $d->id,
                'medicamento' => $d->medicamento,
                'dosis' => $d->dosis,
                'frecuencia' => $d->frecuencia,
                'duracion' => $d->duracion,
            ];
        }
    }

    public function addMedicamento()
    {
        $this->medicamentos[] = [
            'id' => null,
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

    public function update()
    {
        $this->receta->update([
            'fecha' => $this->fecha,
        ]);

        // Borrar detalles actuales
        $this->receta->detalles()->delete();

        // Volver a crear detalles
        foreach ($this->medicamentos as $item) {
            DetalleReceta::create([
                'receta_id' => $this->receta->id,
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
        return view('livewire.recetas.edit')
            ->layout('layouts.app');
    }
}
