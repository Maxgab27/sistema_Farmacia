@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-75">
    <div class="text-center p-5 shadow-lg bg-white rounded-4 border-0">
        {{-- Título principal --}}
        <h1 class="display-4 fw-bold text-primary mb-3">Sistema de Registro de Pacientes</h1>
        <p class="lead text-secondary mb-4">
            Gestión eficiente y centralizada de tratamientos, diagnósticos y control médico.
        </p>

        {{-- Botones de acción --}}
        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/home') }}" class="btn btn-primary btn-lg px-4 shadow-sm">
                        Ir al Panel (Dashboard)
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4">
                        Iniciar Sesión
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 shadow-sm">
                            Registrarse
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
</div>
@endsection