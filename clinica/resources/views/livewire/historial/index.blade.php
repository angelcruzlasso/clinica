<div class="container mt-4">
    <h1>Historial Médico</h1>

    <input type="text" wire:model.live="search" class="form-control mb-3"
           placeholder="Buscar diagnóstico o tratamiento...">

    <a href="{{ route('historial.create') }}" class="btn btn-primary mb-3">Nuevo registro</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Paciente</th>
                <th>Doctor</th>
                <th>Diagnóstico</th>
                <th>Opciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($historiales as $h)
                <tr>
                    <td>{{ $h->id }}</td>
                    <td>{{ $h->cita->paciente->usuario->nombre }} {{ $h->cita->paciente->usuario->apellido }}</td>
                    <td>{{ $h->cita->doctor->usuario->nombre }} {{ $h->cita->doctor->usuario->apellido }}</td>
                    <td>{{ $h->diagnostico }}</td>
                    <td>
                        <a class="btn btn-warning btn-sm"
                           href="{{ route('historial.edit', $h->id) }}">
                           Editar
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
