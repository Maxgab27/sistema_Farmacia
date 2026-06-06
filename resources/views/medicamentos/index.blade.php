@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="background-color: #e0f7fa; min-height: 100vh;">
    <div class="container">
        
        {{-- Encabezado --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold" style="color: #006064;">Lista de Medicamentos</h2>
                <p class="text-muted">Control de inventario y farmacia</p>
            </div>
            <a href="{{ route('medicamentos.create') }}" class="btn btn-lg shadow-sm" 
               style="background-color: #00acc1; color: white;">
                <i class="fas fa-plus-circle me-2"></i> Registrar Nuevo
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
                                <th>Dosis</th>
                                <th>Proveedor</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($medicamentos as $medicamento)
                            <tr>
                                <td class="p-3 fw-bold" style="color: #004d40;">{{ $medicamento->nombre }}</td>
                                <td>{{ $medicamento->dosis }}</td>
                                <td>{{ $medicamento->proveedor }}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('medicamentos.show', $medicamento->id) }}" class="btn btn-sm btn-outline-info">Ver</a>
                                        <a href="{{ route('medicamentos.edit', $medicamento->id) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fas fa-pills fa-3x mb-3 opacity-50"></i>
                                    <h5>No hay medicamentos registrados</h5>
                                    <p>Haz clic en "Registrar Nuevo" para empezar.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection