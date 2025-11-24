<div>
    <h1>Editar Especialidad</h1>

    <form wire:submit.prevent="update">

        <label>Nombre</label>
        <input type="text" wire:model="nombre"><br><br>

        <label>Descripción</label>
        <textarea wire:model="descripcion"></textarea><br><br>

        <button type="submit">Actualizar</button>

    </form>
</div>
