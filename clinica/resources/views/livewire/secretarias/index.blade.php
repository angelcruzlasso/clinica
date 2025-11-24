<div>
    <h1>Secretarias</h1>

    <a href="{{ route('secretarias.create') }}">Registrar secretaria</a>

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
            @foreach ($secretarias as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->usuario->nombre }} {{ $s->usuario->apellido }}</td>
                    <td>{{ $s->licencia }}</td>

                    <td>
                        <a href="{{ route('secretarias.edit', $s->id) }}">Editar</a>

                        <button wire:click="delete({{ $s->id }})" 
                                style="color:red; background:none; border:none; cursor:pointer;">
                                Eliminar
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
