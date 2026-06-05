@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Mensaje de bienvenida --}}
    <div class="row justify-content-center mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Panel de Control') }}</div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    {{ __('¡Bienvenido al Sistema de Farmacia!') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Panel de Control Principal --}}
    <div class="row mb-4">
        <div class="col-12">
            <h2>Gestión del Sistema</h2>
            <hr>
        </div>
    </div>

    {{-- Fila 1 --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <h5 class="card-title">Pacientes</h5>
                    <p class="card-text">Gestionar registros</p>
                    <a href="{{ route('pacientes.index') }}" class="btn btn-primary">Ver lista</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <h5 class="card-title">Médicos</h5>
                    <p class="card-text">Personal médico</p>
                    <a href="{{ route('medicos.index') }}" class="btn btn-primary">Ver lista</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <h5 class="card-title">Citas</h5>
                    <p class="card-text">Agenda médica</p>
                    <a href="{{ route('citas.index') }}" class="btn btn-primary">Ver lista</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <h5 class="card-title">Diagnósticos</h5>
                    <p class="card-text">Historial clínico</p>
                    <a href="{{ route('diagnosticos.index') }}" class="btn btn-primary">Ver lista</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Fila 2 --}}
    <div class="row">
        <div class="col-md-3">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <h5 class="card-title">Tratamientos</h5>
                    <p class="card-text">Planes médicos</p>
                    <a href="{{ route('tratamientos.index') }}" class="btn btn-success">Ver lista</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <h5 class="card-title">Medicamentos</h5>
                    <p class="card-text">Inventario y control</p>
                    <a href="{{ route('medicamentos.index') }}" class="btn btn-success">Ver lista</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection