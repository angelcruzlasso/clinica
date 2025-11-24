<div>
    <h1>Editar Doctor</h1>

    <form wire:submit.prevent="update">

        <label>Licencia médica</label>
        <input type="text" wire:model="licencia"><br><br>

        <label>Especialidades</label><br>
        @foreach ($listaEspecialidades as $esp)
            <input type="checkbox" wire:model="especialidades" value="{{ $esp->id }}">
            {{ $esp->nombre }} <br>
        @endforeach

        <br>
        <button type="submit">Actualizar</button>
    </form>
</div>
