@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Gestión de Vacaciones</h2>
        <a href="{{ route('admin.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg"></i> Nueva Vacación
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Título</th>
                            <th>País</th>
                            <th>Precio</th>
                            <th>Tipo</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vacaciones as $v)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold">{{ $v->titulo }}</span>
                            </td>
                            <td>{{ $v->pais }}</td>
                            <td><span class="badge bg-light text-dark border">{{ number_format($v->precio, 2) }}€</span></td>
                            <td>{{ $v->tipo->nombre }}</td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('admin.edit', $v->id) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $v->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <div class="modal fade" id="deleteModal{{ $v->id }}" tabindex="-1" aria-hidden="true text-start">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Confirmar Eliminación</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start py-4">
                                                <p class="mb-1 text-muted">Estás a punto de borrar permanentemente:</p>
                                                <h5 class="fw-bold text-dark">{{ $v->titulo }}</h5>
                                                <p class="text-danger small mt-3 mb-0">
                                                    <i class="bi bi-info-circle"></i> Esta acción no se puede deshacer y borrará reservas asociadas.
                                                </p>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <form action="{{ route('admin.destroy', $v->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger px-4">Sí, eliminar vacación</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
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