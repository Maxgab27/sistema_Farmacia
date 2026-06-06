@extends('layouts.app')

@section('content')
{{-- Fondo color turquesa suave --}}
<div class="container-fluid py-5" style="background-color: #e0f7fa; min-height: 100vh;">
    <div class="container">
        
        {{-- Encabezado --}}
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="fw-bolder display-5" style="color: #006064;">Panel de Control</h1>
                <p class="lead" style="color: #00838f;">Sistema de Gestión Farmacéutica</p>
                <hr class="w-25 mx-auto mt-4" style="border-top: 3px solid #00acc1;">
            </div>
        </div>

        @if (session('status'))
            <div class="alert alert-success shadow-sm mb-4" role="alert">
                {{ session('status') }}
            </div>
        @endif

        {{-- Grilla de tarjetas --}}
        <div class="row g-4 justify-content-center">
            @php
                $items = [
                    ['titulo' => 'Pacientes', 'desc' => 'Gestionar registros', 'ruta' => 'pacientes.index', 'icon' => 'fa-users'],
                    ['titulo' => 'Médicos', 'desc' => 'Personal médico', 'ruta' => 'medicos.index', 'icon' => 'fa-user-md'],
                    ['titulo' => 'Citas', 'desc' => 'Agenda médica', 'ruta' => 'citas.index', 'icon' => 'fa-calendar-alt'],
                    ['titulo' => 'Diagnósticos', 'desc' => 'Historial clínico', 'ruta' => 'diagnosticos.index', 'icon' => 'fa-stethoscope'],
                    ['titulo' => 'Tratamientos', 'desc' => 'Planes médicos', 'ruta' => 'tratamientos.index', 'icon' => 'fa-pills'],
                    ['titulo' => 'Medicamentos', 'desc' => 'Inventario', 'ruta' => 'medicamentos.index', 'icon' => 'fa-medkit'],
                ];
            @endphp

            @foreach($items as $item)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm transition-card">
                    <div class="card-body d-flex flex-column align-items-center p-4">
                        <div class="mb-3 p-3 rounded-circle" style="background-color: #b2ebf2; color: #006064;">
                            <i class="fas {{ $item['icon'] }} fa-2x"></i>
                        </div>
                        <h5 class="card-title fw-bold mt-2" style="color: #004d40;">{{ $item['titulo'] }}</h5>
                        <p class="card-text text-muted small text-center flex-grow-1">{{ $item['desc'] }}</p>
                        
                        {{-- Botón turquesa más grande --}}
                        <a href="{{ route($item['ruta']) }}" class="btn w-100 py-2 mt-3 fw-bold shadow-sm" 
                           style="background-color: #00acc1; color: white; border: none;">
                           Acceder
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Estilos personalizados --}}
<style>
    .transition-card {
        transition: all 0.3s ease;
    }
    .transition-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        background-color: #f1fcfd;
    }
    /* Efecto hover en el botón */
    .btn:hover {
        filter: brightness(90%);
        color: white !important;
    }
</style>
@endsection