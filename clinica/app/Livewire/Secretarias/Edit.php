<?php
namespace App\Livewire\Secretarias;

use Livewire\Component;
use App\Models\Secretaria;

class Edit extends Component
{
    public $secretaria;
    public $licencia;

    public function mount($secretaria)
    {
        $this->secretaria = Secretaria::findOrFail($secretaria);

        $this->licencia = $this->secretaria->licencia;
    }

    public function update()
    {
        $this->validate([
            'licencia' => 'required',
        ]);

        $this->secretaria->update([
            'licencia' => $this->licencia,
        ]);

        return redirect()->route('secretarias.index');
    }

    public function render()
    {
        return view('livewire.secretarias.edit')
            ->layout('layouts.app');
    }
}
