<div>
    <h1>Editar Paciente</h1>

    <form wire:submit.prevent="update">

        <label>Teléfono</label>
        <input type="text" wire:model="telefono"><br><br>

        <label>Dirección</label>
        <input type="text" wire:model="direccion"><br><br>

        <button type="submit">Actualizar</button>
    </form>
</div>
