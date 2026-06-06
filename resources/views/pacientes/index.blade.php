@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #006064;">Directorio de Pacientes</h2>
            <p class="text-muted">Gestión centralizada de expedientes clínicos</p>
        </div>
        <a href="{{ route('pacientes.create') }}" class="btn btn-lg shadow-sm" 
           style="background-color: #00acc1; color: white;">
            <i class="fas fa-user-plus me-2"></i> Agregar Paciente
        </a>
    </div>

    {{-- Tarjeta de Tabla --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #b2ebf2; color: #006064;">
                        <tr>
                            <th class="p-3">Información del Paciente</th>
                            <th>Contacto</th>
                            <th>Tipo Sangre</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pacientes as $p)
                        <tr>
                            <td class="p-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 45px; height: 45px; color: #00acc1;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="color: #004d40;">{{ $p->nombre }} {{ $p->apellido }}</div>
                                        <div class="text-muted small">ID: {{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $p->telefono }}</td>
                            <td>
                                <span class="badge rounded-pill" style="background-color: #00838f;">{{ $p->tipo_sangre }}</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('pacientes.show', $p->id) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                    <a href="{{ route('pacientes.edit', $p->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                    
                                    {{-- Formulario de Eliminación --}}
                                    <form action="{{ route('pacientes.destroy', $p->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro que deseas eliminar a este paciente?')">
                                            Eliminar
                                        </button>
                                    </form>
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
@endsection