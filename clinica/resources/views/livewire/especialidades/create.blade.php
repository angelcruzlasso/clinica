<div>
    <h1>Nueva Especialidad</h1>

    <form wire:submit.prevent="save">

        <label>Nombre</label>
        <input type="text" wire:model="nombre"><br><br>

        <label>Descripción</label>
        <textarea wire:model="descripcion"></textarea><br><br>

        <button type="submit">Guardar</button>

    </form>
</div>
