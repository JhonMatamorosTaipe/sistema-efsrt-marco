<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProgramaEstudioController;
use App\Http\Controllers\ModuloController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\PracticaController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});
Route::middleware(['auth', 'role:Administrador'])->group(function () {
    Route::resource('programas', ProgramaEstudioController::class);
    Route::resource('modulos', ModuloController::class);
    Route::resource('usuarios', UserController::class);
    
    // Solo admin puede eliminar o crear
});
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('programas', ProgramaEstudioController::class);
    Route::resource('modulos', ModuloController::class);
    Route::resource('estudiantes', EstudianteController::class);
    Route::resource('empresas', EmpresaController::class);
    Route::resource('practicas', PracticaController::class);

    // Constancia PDF
    Route::get('practicas/{practica}/constancia', [PracticaController::class, 'generarConstancia'])
        ->name('practicas.constancia');

    Route::get('estudiantes/{estudiante}/constancia-general', [EstudianteController::class, 'constanciaGeneral'])
        ->name('estudiantes.constancia-general');
});



require __DIR__ . '/auth.php';