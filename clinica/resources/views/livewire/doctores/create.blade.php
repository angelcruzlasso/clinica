<div>
    <h1>Registrar Doctor</h1>

    <form wire:submit.prevent="save">

        <label>Nombre</label>
        <input type="text" wire:model="nombre"><br><br>

        <label>Apellido</label>
        <input type="text" wire:model="apellido"><br><br>

        <label>Edad</label>
        <input type="number" wire:model="edad"><br><br>

        <label>Fecha nacimiento</label>
        <input type="date" wire:model="fecha_nac"><br><br>

        <label>Licencia médica</label>
        <input type="text" wire:model="licencia"><br><br>

        <label>Especialidades</label><br>
        @foreach ($listaEspecialidades as $esp)
            <input type="checkbox" wire:model="especialidades" value="{{ $esp->id }}">
            {{ $esp->nombre }} <br>
        @endforeach

        <br>
        <button type="submit">Guardar</button>
    </form>
</div>
