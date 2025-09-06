<?php


use App\Http\Controllers\MedicosController;
use App\Http\Controllers\PacientesController;
use App\Http\Controllers\CitasController;
use App\Http\Controllers\EspecialidadesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Pacientes
Route::get('listarPacientes', [PacientesController::class, 'index']);// Listar todos los pacientes
Route::post('crearPacientes', [PacientesController::class, 'store']);// Crear un nuevo paciente
Route::get('paciente/{id}', [PacientesController::class, 'show']);// Ver un paciente específico
Route::put('actualizarPacientes/{id}', [PacientesController::class, 'update']); // Actualizar un paciente
Route::delete('eliminarPacientes/{id}', [PacientesController::class, 'destroy']); // Eliminar un paciente

// Médicos
Route::get('listarMedicos', [MedicosController::class, 'index']);       // GET: Listar médicos
Route::post('crearMedicos', [MedicosController::class, 'store']);
Route::get('medicos/{id}', [MedicosController::class, 'show']);  // GET: Mostrar médico por ID
Route::put('actualizarMedicos/{id}', [MedicosController::class, 'update']);
Route::delete('eliminarMedicos/{id}', [MedicosController::class, 'destroy']); // DELETE: Eliminar médico

// Citas
Route::get('listarCitas', [CitasController::class, 'index']);       // GET: Listar médicos
Route::post('crearCitas', [CitasController::class, 'store']);
Route::get('citas/{id}', [CitasController::class, 'show']);  // GET: Mostrar médico por ID
Route::put('actualizarCitas/{id}', [CitasController::class, 'update']);
Route::delete('eliminarCitas/{id}', [CitasController::class, 'destroy']); // DELETE: Eliminar médico

// Citas
Route::get('listarEspecialidades', [EspecialidadesController::class, 'index']);       // GET: Listar médicos
Route::post('crearEspecialidades', [EspecialidadesController::class, 'store']);
Route::get('especialidades/{id}', [EspecialidadesController::class, 'show']);  // GET: Mostrar médico por ID
Route::put('actualizarEspecialidades/{id}', [EspecialidadesController::class, 'update']);
Route::delete('eliminarEspecialidades/{id}', [EspecialidadesController::class, 'destroy']); // DELETE: Eliminar médico
