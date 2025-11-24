<div>
    <h1>Enfermeras</h1>

    <a href="{{ route('enfermeras.create') }}">Registrar enfermera</a>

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
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($enfermeras as $e)
                <tr>
                    <td>{{ $e->id }}</td>
                    <td>{{ $e->usuario->nombre }} {{ $e->usuario->apellido }}</td>
                    <td>{{ $e->licencia }}</td>

                    <td>
                        <a href="{{ route('enfermeras.edit', $e->id) }}">Editar</a>

                        <button wire:click="delete({{ $e->id }})" 
                            style="color:red; background:none; border:none; cursor:pointer;">
                            Eliminar
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
