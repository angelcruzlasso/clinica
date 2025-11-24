<div>
    <h1>Crear Historial Médico</h1>

    <form wire:submit.prevent="save">

        <label>Cita</label><br>
        <select wire:model="cita_id">
            <option value="">Seleccione...</option>

            @foreach ($citas as $c)
                <option value="{{ $c->id }}">
                    {{ $c->paciente->usuario->nombre }} {{ $c->paciente->usuario->apellido }}
                    - Doctor: {{ $c->doctor->usuario->nombre }}
                    - Fecha: {{ $c->fecha }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Diagnóstico</label><br>
        <textarea wire:model="diagnostico"></textarea><br><br>

        <label>Tratamiento</label><br>
        <textarea wire:model="tratamiento"></textarea><br><br>

        <label>Notas adicionales</label><br>
        <textarea wire:model="notas"></textarea><br><br>

        <button type="submit">Guardar</button>
    </form>
</div>
