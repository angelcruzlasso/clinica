<div>
    <h1>Crear Paciente</h1>

    <form wire:submit.prevent="save">

        <label>Nombre</label>
        <input type="text" wire:model="nombre"><br><br>

        <label>Apellido</label>
        <input type="text" wire:model="apellido"><br><br>

        <label>Edad</label>
        <input type="number" wire:model="edad"><br><br>

        <label>Fecha nacimiento</label>
        <input type="date" wire:model="fecha_nac"><br><br>

        <label>Teléfono</label>
        <input type="text" wire:model="telefono"><br><br>

        <label>Dirección</label>
        <input type="text" wire:model="direccion"><br><br>

        <button type="submit">Guardar</button>
    </form>
</div>
