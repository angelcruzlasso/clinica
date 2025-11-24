<div>
    <h1>Registrar Enfermera</h1>

    <form wire:submit.prevent="save">

        <label>Nombre</label>
        <input type="text" wire:model="nombre"><br><br>

        <label>Apellido</label>
        <input type="text" wire:model="apellido"><br><br>

        <label>Edad</label>
        <input type="number" wire:model="edad"><br><br>

        <label>Fecha de nacimiento</label>
        <input type="date" wire:model="fecha_nac"><br><br>

        <label>Licencia</label>
        <input type="text" wire:model="licencia"><br><br>

        <button type="submit">Guardar</button>

    </form>
</div>
