<div>
    <h1>Recetas</h1>

    <a href="{{ route('recetas.create') }}">Crear receta</a>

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
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($recetas as $receta)
                <tr>
                    <td>{{ $receta->id }}</td>
                    <td>{{ $receta->historial->cita->paciente->usuario->nombre }} {{ $receta->historial->cita->paciente->usuario->apellido }}</td>
                    <td>{{ $receta->historial->cita->doctor->usuario->nombre }} {{ $receta->historial->cita->doctor->usuario->apellido }}</td>
                    <td>{{ $receta->fecha }}</td>

                    <td>
                        <a href="{{ route('recetas.edit', $receta->id) }}">Editar</a>

                        <button wire:click="delete({{ $receta->id }})" 
                            style="color:red; background:none; border:none; cursor:pointer;">
                            Eliminar
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
