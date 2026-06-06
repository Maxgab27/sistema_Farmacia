<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\DiagnosticoController;
use App\Http\Controllers\TratamientoController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController; 
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// --- RUTA DE PRUEBA TEMPORAL ---
Route::get('/test-env', function () {
    dd(
        env('APP_NAME'),
        env('GITHUB_CLIENT_ID')
    );
});

// --- RUTAS DE SOCIALITE (GOOGLE) ---
Route::get('/login/google', [LoginController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [LoginController::class, 'handleGoogleCallback']);

// --- RUTAS DE SOCIALITE (GITHUB) ---
Route::get('/login/github', [LoginController::class, 'redirectToGithub'])->name('login.github');
Route::get('/login/github/callback', [LoginController::class, 'handleGithubCallback']);

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Rutas de recursos para el sistema (Solo para usuarios autenticados)
Route::middleware(['auth'])->group(function () {
    Route::resource('pacientes', PacienteController::class);
    Route::resource('medicos', MedicoController::class);
    Route::resource('citas', CitaController::class);
    Route::resource('diagnosticos', DiagnosticoController::class);
    
    // --- NUEVAS RUTAS ---
    Route::resource('tratamientos', TratamientoController::class);
    Route::resource('medicamentos', MedicamentoController::class);
});