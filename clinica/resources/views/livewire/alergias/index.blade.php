<div>
    <h1>Alergias</h1>

    <a href="{{ route('alergias.create') }}">Nueva alergia</a>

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
                <th>Alergia</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($alergias as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>{{ $a->nombre }}</td>
                    <td>{{ $a->descripcion }}</td>

                    <td>
                        <a href="{{ route('alergias.edit', $a->id) }}">Editar</a>

                        <button wire:click="delete({{ $a->id }})" 
                                style="color:red; background:none; border:none; cursor:pointer;">
                            Eliminar
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
