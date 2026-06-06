@extends('layouts.app')

@section('content')

<style>
    body {
    min-height: 100vh;

    background:
        linear-gradient(rgba(15, 23, 42, 0.75),
        rgba(15, 23, 42, 0.85)),
        url('{{ asset('img/imagensenati.jpg') }}');

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

    .glass-card {
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255,255,255,0.2);
        box-shadow: 0 20px 50px rgba(0,0,0,.3);
    }

    .feature-card {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 18px;
        transition: .3s;
    }

    .feature-card:hover {
        transform: translateY(-8px);
        background: rgba(255,255,255,0.12);
    }

    .hero-title {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 800;
        color: white;
        text-shadow: 0 4px 15px rgba(0,0,0,.3);
    }

    .hero-subtitle {
        color: rgba(255,255,255,.85);
        font-size: 1.2rem;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #38bdf8;
    }

    .btn-custom {
        transition: .3s;
    }

    .btn-custom:hover {
        transform: translateY(-3px);
    }
</style>

<div class="container py-5">

{{-- HERO --}}
<div class="glass-card rounded-5 p-5 text-center mb-5">

    <div class="mb-4">
        <i class="fas fa-hospital fa-4x text-info"></i>
    </div>

    <h1 class="hero-title">
        Sistema Hospitalario
    </h1>

    <p class="hero-subtitle mt-3 mb-4">
        Plataforma integral para la administración de pacientes, médicos,
        diagnósticos, tratamientos y medicamentos.
    </p>

    <div class="d-flex justify-content-center gap-3 flex-wrap">

        @if (Route::has('login'))
            @auth
                <a href="{{ url('/home') }}"
                   class="btn btn-info btn-lg px-5 btn-custom fw-bold">
                    <i class="fas fa-chart-line me-2"></i>
                    Ir al Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="btn btn-outline-light btn-lg px-5 btn-custom">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Iniciar Sesión
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="btn btn-light btn-lg px-5 btn-custom fw-bold">
                        <i class="fas fa-user-plus me-2"></i>
                        Registrarse
                    </a>
                @endif
            @endauth
        @endif

    </div>
</div>

{{-- ESTADÍSTICAS --}}
<div class="row text-center mb-5">

    <div class="col-md-4 mb-3">
        <div class="glass-card rounded-4 p-4">
            <div class="stat-number">24/7</div>
            <p class="text-light mb-0">Disponibilidad</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="glass-card rounded-4 p-4">
            <div class="stat-number">100%</div>
            <p class="text-light mb-0">Control Digital</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="glass-card rounded-4 p-4">
            <div class="stat-number">+5</div>
            <p class="text-light mb-0">Módulos Integrados</p>
        </div>
    </div>

</div>

{{-- FUNCIONALIDADES --}}
<div class="row g-4">

    <div class="col-md-4">
        <div class="feature-card p-4 h-100 text-center">
            <i class="fas fa-user-injured fa-3x text-info mb-3"></i>
            <h4 class="text-white">Pacientes</h4>
            <p class="text-light">
                Registro completo y seguimiento detallado de pacientes.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="feature-card p-4 h-100 text-center">
            <i class="fas fa-user-md fa-3x text-success mb-3"></i>
            <h4 class="text-white">Médicos</h4>
            <p class="text-light">
                Gestión eficiente del personal médico y especialidades.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="feature-card p-4 h-100 text-center">
            <i class="fas fa-notes-medical fa-3x text-warning mb-3"></i>
            <h4 class="text-white">Tratamientos</h4>
            <p class="text-light">
                Control y seguimiento de diagnósticos y medicamentos.
            </p>
        </div>
    </div>

</div>


</div>

@endsection
