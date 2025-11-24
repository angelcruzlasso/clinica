<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-4">
    <a class="navbar-brand fw-bold text-white" href="#">
        🏥 Clínica
    </a>

    <div class="ms-auto">
        <span class="text-white me-3">
            {{ auth()->user()->nombre }} {{ auth()->user()->apellido }}
        </span>

        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button class="btn btn-light btn-sm">Cerrar sesión</button>
        </form>
    </div>
</nav>
