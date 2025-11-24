<div>
    <h1>Editar Receta</h1>

    <form wire:submit.prevent="update">

        <label>Fecha</label><br>
        <input type="date" wire:model="fecha"><br><br>

        <h3>Medicamentos</h3>

        <button type="button" wire:click="addMedicamento">+ Agregar medicamento</button>

        <br><br>

        @foreach ($medicamentos as $index => $m)
            <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
                
                <label>Medicamento</label><br>
                <input type="text" wire:model="medicamentos.{{ $index }}.medicamento"><br><br>

                <label>Dosis</label><br>
                <input type="text" wire:model="medicamentos.{{ $index }}.dosis"><br><br>

                <label>Frecuencia</label><br>
                <input type="text" wire:model="medicamentos.{{ $index }}.frecuencia"><br><br>

                <label>Duración</label><br>
                <input type="text" wire:model="medicamentos.{{ $index }}.duracion"><br><br>

                <button type="button" wire:click="removeMedicamento({{ $index }})" 
                    style="color:red;">Eliminar</button>
            </div>
        @endforeach

        <button type="submit">Actualizar</button>

    </form>
</div>
