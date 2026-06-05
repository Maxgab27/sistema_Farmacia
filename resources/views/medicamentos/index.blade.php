@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Cabecera con título y botón --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">Lista de Medicamentos</h2>
        <a href="{{ route('medicamentos.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus"></i> Registrar Nuevo
        </a>
    </div>

    {{-- Tarjeta contenedora --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Nombre</th>
                            <th>Dosis</th>
                            <th>Proveedor</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($medicamentos as $medicamento)
                        <tr>
                            <td class="align-middle fw-bold">{{ $medicamento->nombre }}</td>
                            <td class="align-middle">{{ $medicamento->dosis }}</td>
                            <td class="align-middle">{{ $medicamento->proveedor }}</td>
                            <td class="text-center align-middle">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('medicamentos.show', $medicamento->id) }}" class="btn btn-sm btn-info text-white">Ver</a>
                                    <a href="{{ route('medicamentos.edit', $medicamento->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted">
                                    <h5>No hay medicamentos registrados</h5>
                                    <p>Haz clic en "Registrar Nuevo" para empezar.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Estilo adicional para asegurar visibilidad si el CSS de la app falla --}}
<style>
    .card { background-color: #ffffff !important; }
    .table { color: #212529 !important; }
</style>
@endsection