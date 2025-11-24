<div>
    <h1>Crear Cita</h1>

    <form wire:submit.prevent="save">

        <label>Paciente</label><br>
        <select wire:model="paciente_id">
            <option value="">Seleccione...</option>
            @foreach ($pacientes as $p)
                <option value="{{ $p->id }}">
                    {{ $p->usuario->nombre }} {{ $p->usuario->apellido }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Doctor</label><br>
        <select wire:model="doctor_id">
            <option value="">Seleccione...</option>
            @foreach ($doctores as $d)
                <option value="{{ $d->id }}">
                    {{ $d->usuario->nombre }} {{ $d->usuario->apellido }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Especialidad</label><br>
        <select wire:model="especialidad_id">
            <option value="">Seleccione...</option>
            @foreach ($especialidades as $esp)
                <option value="{{ $esp->id }}">{{ $esp->nombre }}</option>
            @endforeach
        </select>
        <br><br>

        <label>Fecha</label><br>
        <input type="date" wire:model="fecha"><br><br>

        <label>Hora</label><br>
        <input type="time" wire:model="hora"><br><br>

        <label>Motivo</label><br>
        <textarea wire:model="motivo"></textarea><br><br>

        <button type="submit">Guardar</button>
    </form>

</div>
