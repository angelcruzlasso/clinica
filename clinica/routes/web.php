<?php

use Illuminate\Support\Facades\Route;

// ===============================
// LOGIN & WELCOME
// ===============================
Route::get('/', function () {
    return view('welcome');
});

// ===============================
// ADMIN (role_id = 1)
// ===============================
Route::middleware(['auth', 'role:1'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Aquí iría el CRUD de usuarios si lo haces luego
    // Route::resource('/usuarios', UsuarioController::class);
});

// ===============================
// SECRETARIA (role_id = 4)
// Maneja: Citas, Pacientes
// ===============================

use App\Livewire\Citas\Index as CitasIndex;
use App\Livewire\Citas\Create as CitasCreate;
use App\Livewire\Citas\Edit as CitasEdit;

Route::middleware(['auth', 'role:4'])->group(function () {
    Route::get('/citas', CitasIndex::class)->name('citas.index');
    Route::get('/citas/crear', CitasCreate::class)->name('citas.create');
    Route::get('/citas/{cita}/editar', CitasEdit::class)->name('citas.edit');
});

use App\Livewire\Pacientes\Index as PacientesIndex;
use App\Livewire\Pacientes\Create as PacientesCreate;
use App\Livewire\Pacientes\Edit as PacientesEdit;

Route::middleware(['auth', 'role:4'])->group(function () {
    Route::get('/pacientes', PacientesIndex::class)->name('pacientes.index');
    Route::get('/pacientes/crear', PacientesCreate::class)->name('pacientes.create');
    Route::get('/pacientes/{paciente}/editar', PacientesEdit::class)->name('pacientes.edit');
});

// ===============================
// DOCTOR (role_id = 2)
// Maneja: Sus citas, historial médico, recetas
// ===============================

use App\Livewire\Historial\Index as HistorialIndex;
use App\Livewire\Historial\Create as HistorialCreate;
use App\Livewire\Historial\Edit as HistorialEdit;

Route::middleware(['auth', 'role:2'])->group(function () {
    Route::get('/doctor/historial', HistorialIndex::class)->name('historial.index');
    Route::get('/doctor/historial/crear', HistorialCreate::class)->name('historial.create');
    Route::get('/doctor/historial/{historial}/editar', HistorialEdit::class)->name('historial.edit');
});

// ===============================
// ENFERMERA (role_id = 3)
// Maneja: notas, observaciones
// ===============================
Route::middleware(['auth', 'role:3'])->group(function () {
    // Aquí luego agregamos rutas de enfermería
});

// ===============================
// PACIENTE (role_id = 5)
// Puede: ver y crear sus citas
// ===============================

Route::middleware(['auth', 'role:5'])->group(function () {
    Route::get('/mis-citas', function () {
        return view('paciente.citas');
    })->name('paciente.citas');
});

// ===============================
// PERFIL GENERAL (cualquier usuario logueado)
// ===============================

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

require __DIR__.'/auth.php';
