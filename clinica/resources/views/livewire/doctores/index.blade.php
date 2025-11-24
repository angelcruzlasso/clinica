<div>
    <h1>Doctores</h1>

    <a href="{{ route('doctores.create') }}">Registrar doctor</a>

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
                <th>Licencia</th>
                <th>Especialidades</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($doctores as $doctor)
                <tr>
                    <td>{{ $doctor->id }}</td>
                    <td>{{ $doctor->usuario->nombre }} {{ $doctor->usuario->apellido }}</td>
                    <td>{{ $doctor->licencia }}</td>
                    <td>
                        @foreach ($doctor->especialidades as $esp)
                            {{ $esp->nombre }} <br>
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('doctores.edit', $doctor->id) }}">Editar</a>

                        <button wire:click="delete({{ $doctor->id }})" 
                                style="color:red; background:none; border:none; cursor:pointer;">
                                Eliminar
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
