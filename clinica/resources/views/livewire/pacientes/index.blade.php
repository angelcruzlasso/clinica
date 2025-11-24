<div>
    <h1>Pacientes</h1>

    <a href="{{ route('pacientes.create') }}">Crear paciente</a>

    <input type="text" wire:model="search" placeholder="Buscar..." style="margin-left:20px;">

    @if (session()->has('message'))
        <div style="color: green; margin-top:10px;">
            {{ session('message') }}
        </div>
    @endif

    <table border="1" cellpadding="10" cellspacing="0" style="margin-top:20px; width:100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre completo</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pacientes as $paciente)
                <tr>
                    <td>{{ $paciente->id }}</td>
                    <td>{{ $paciente->usuario->nombre }} {{ $paciente->usuario->apellido }}</td>
                    <td>{{ $paciente->telefono }}</td>
                    <td>{{ $paciente->direccion }}</td>

                    <td>
                        <a href="{{ route('pacientes.edit', $paciente->id) }}">Editar</a>

                        <button wire:click="delete({{ $paciente->id }})" 
                            style="color:red; background:none; border:none; cursor:pointer;">
                            Eliminar
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
