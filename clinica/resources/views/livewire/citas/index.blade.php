<div>
    <h1>Citas</h1>

    <a href="{{ route('citas.create') }}">Crear cita</a>

    <input type="text" wire:model="search" placeholder="Buscar paciente..." style="margin-left:20px;">

    @if (session()->has('message'))
        <div style="color: green; margin-top:10px;">
            {{ session('message') }}
        </div>
    @endif

    <table border="1" cellpadding="10" cellspacing="0" style="margin-top:20px; width:100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Paciente</th>
                <th>Doctor</th>
                <th>Especialidad</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Motivo</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($citas as $cita)
                <tr>
                    <td>{{ $cita->id }}</td>
                    <td>{{ $cita->paciente->usuario->nombre }} {{ $cita->paciente->usuario->apellido }}</td>
                    <td>{{ $cita->doctor->usuario->nombre }} {{ $cita->doctor->usuario->apellido }}</td>
                    <td>{{ $cita->especialidad->nombre }}</td>
                    <td>{{ $cita->fecha }}</td>
                    <td>{{ $cita->hora }}</td>
                    <td>{{ $cita->motivo }}</td>

                    <td>
                        <a href="{{ route('citas.edit', $cita->id) }}">Editar</a>

                        <button wire:click="delete({{ $cita->id }})" 
                            style="color:red; background:none; border:none; cursor:pointer;">
                            Eliminar
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
