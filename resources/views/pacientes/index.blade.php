@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center mb-4">
        <div class="col-md-10 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-dark mb-0">Directorio de Pacientes</h2>
                <p class="text-muted">Gestión centralizada de expedientes clínicos</p>
            </div>
            <a href="{{ route('pacientes.create') }}" class="btn btn-primary btn-lg shadow-sm">
                <i class="bi bi-plus-lg"></i> Agregar Paciente
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="text-uppercase text-secondary" style="font-size: 0.75rem; letter-spacing: 1px;">
                                <tr>
                                    <th class="py-3">Información del Paciente</th>
                                    <th class="py-3">Contacto</th>
                                    <th class="py-3">Tipo Sangre</th>
                                    <th class="py-3 text-end">Acciones</th>
                                </tr>
                            </thead>
                            <style>
    body {
        background-color: #e8f5e9 !important; /* El color más claro de fondo */
        color: #455a64; /* Color de texto legible */
        font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
        background-color: #263238 !important; /* El más oscuro para contraste */
    }
    .card {
        border: none;
        border-radius: 15px;
    }
    .card-header {
        background-color: #c8e6c9 !important;
        color: #263238;
        font-weight: bold;
        border-radius: 15px 15px 0 0 !important;
    }
    .btn-primary {
        background-color: #80cbc4 !important;
        border: none;
        color: #263238;
        font-weight: 600;
    }
    .btn-primary:hover {
        background-color: #4db6ac !important; /* Un tono más oscuro al pasar el mouse */
    }
</style>
                            <tbody>
                                @foreach($pacientes as $p)
                                <tr>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <i class="bi bi-person-fill text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $p->nombre }} {{ $p->apellido }}</div>
                                                <div class="text-muted small">ID: {{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ $p->telefono }}</td>
                                    <td>
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3">{{ $p->tipo_sangre }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <a href="{{ route('pacientes.show', $p->id) }}" class="btn btn-light btn-sm text-primary">Ver</a>
                                            <a href="{{ route('pacientes.edit', $p->id) }}" class="btn btn-light btn-sm text-warning">Editar</a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection