@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('admin.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Cancelar y volver
            </a>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0 fw-bold text-warning"><i class="bi bi-pencil-square me-2"></i>Editar Vacación</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.update', $vacacion->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="titulo" class="form-label fw-bold">Título del viaje</label>
                                <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror" 
                                       value="{{ old('titulo', $vacacion->titulo) }}" required>
                                @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="pais" class="form-label fw-bold">País</label>
                                <input type="text" name="pais" id="pais" class="form-control @error('pais') is-invalid @enderror" 
                                       value="{{ old('pais', $vacacion->pais) }}" required>
                                @error('pais') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="idtipo" class="form-label fw-bold">Tipo de experiencia</label>
                                <select name="idtipo" id="idtipo" class="form-select @error('idtipo') is-invalid @enderror" required>
                                    @foreach($tipos as $tipo)
                                        <option value="{{ $tipo->id }}" 
                                            {{ (old('idtipo', $vacacion->idtipo) == $tipo->id) ? 'selected' : '' }}>
                                            {{ $tipo->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('idtipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="precio" class="form-label fw-bold">Precio (€)</label>
                                <div class="input-group">
                                    <input type="number" step="1" name="precio" id="precio" class="form-control @error('precio') is-invalid @enderror" 
                                           value="{{ old('precio', $vacacion->precio) }}" required>
                                    <span class="input-group-text">€</span>
                                </div>
                                @error('precio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="descripcion" class="form-label fw-bold">Descripción detallada</label>
                                <textarea name="descripcion" id="descripcion" rows="5" class="form-control @error('descripcion') is-invalid @enderror" required>{{ old('descripcion', $vacacion->descripcion) }}</textarea>
                                @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="foto" class="form-label fw-bold">Imagen del viaje</label>
                                <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg fw-bold">
                                <i class="bi bi-check-lg me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection