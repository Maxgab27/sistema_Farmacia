@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background-color: #e0f7fa; min-height: 100vh;">
    <div class="container">
        
        {{-- Encabezado --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold" style="color: #006064;">Lista de Tratamientos</h2>
                <p class="text-muted">Gestión y seguimiento de planes médicos</p>
            </div>
            <a href="{{ route('tratamientos.create') }}" class="btn btn-lg shadow-sm" 
               style="background-color: #00acc1; color: white;">
                <i class="fas fa-plus-circle me-2"></i> Nuevo Tratamiento
            </a>
        </div>

        {{-- Tarjeta de Tabla --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #b2ebf2; color: #006064;">
                            <tr>
                                <th class="p-3">Nombre</th>
                                <th>Descripción</th>
                                <th>Duración</th>
                                <th>Diag. ID</th>
                                <th>Médico ID</th>
                                <th>Estado</th>
                                <th>Frecuencia</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tratamientos as $tratamiento)
                            <tr>
                                <td class="p-3 fw-bold" style="color: #004d40;">{{ $tratamiento->nombre }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($tratamiento->descripcion, 30) }}</td>
                                <td>{{ $tratamiento->duracion }}</td>
                                <td>{{ $tratamiento->diagnostico_id }}</td>
                                <td>{{ $tratamiento->medico_id }}</td>
                                <td>
                                    <span class="badge rounded-pill" style="background-color: #00838f;">
                                        {{ $tratamiento->estado }}
                                    </span>
                                </td>
                                <td>{{ $tratamiento->frecuencia_administracion }}</td>
                                <td class="text-center">
                                    <a href="{{ route('tratamientos.show', $tratamiento->id) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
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
@endsection