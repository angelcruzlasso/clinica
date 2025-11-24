<div class="bg-white border-end" style="width: 240px; min-height: 100vh;">
    <div class="p-3">
        <h5 class="fw-bold">Menú</h5>
        <hr>

        <!-- MENU ADMIN -->
        @if(auth()->user()->role_id == 1)
            <a href="/admin/dashboard" class="d-block mb-2">📋 Dashboard</a>
            <a href="/usuarios" class="d-block mb-2">👤 Usuarios</a>
            <a href="/doctores" class="d-block mb-2">🩺 Doctores</a>
            <a href="/enfermeras" class="d-block mb-2">👩‍⚕️ Enfermeras</a>
            <a href="/secretarias" class="d-block mb-2">🗂 Secretarias</a>
            <a href="/pacientes" class="d-block mb-2">🧑 Pacientes</a>
            <a href="/citas" class="d-block mb-2">📆 Citas</a>
            <a href="/especialidades" class="d-block mb-2">📚 Especialidades</a>
            <a href="/alergias" class="d-block mb-2">⚠️ Alergias</a>
        @endif

        <!-- MENU DOCTOR -->
        @if(auth()->user()->role_id == 2)
            <a href="/doctor/historial" class="d-block mb-2">📋 Historial Médico</a>
            <a href="/doctor/citas" class="d-block mb-2">📆 Mis Citas</a>
            <a href="/recetas" class="d-block mb-2">💊 Recetas</a>
        @endif

        <!-- MENU ENFERMERA -->
        @if(auth()->user()->role_id == 3)
            <a href="/enfermera/citas" class="d-block mb-2">📆 Citas asignadas</a>
            <a href="/notas" class="d-block mb-2">📝 Notas de enfermería</a>
        @endif

        <!-- MENU SECRETARIA -->
        @if(auth()->user()->role_id == 4)
            <a href="/citas" class="d-block mb-2">📆 Gestionar Citas</a>
            <a href="/pacientes" class="d-block mb-2">🧑 Pacientes</a>
            <a href="/doctores" class="d-block mb-2">🩺 Doctores</a>
        @endif

        <!-- MENU PACIENTE -->
        @if(auth()->user()->role_id == 5)
            <a href="/mis-citas" class="d-block mb-2">📆 Mis Citas</a>
            <a href="/citas/crear" class="d-block mb-2">➕ Crear Cita</a>
        @endif
    </div>
</div>
