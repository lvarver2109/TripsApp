@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Ofertas Vacacionales</h1>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form action="{{ route('vacaciones.index') }}" method="GET" class="row g-3 mb-4 p-3 bg-white rounded shadow-sm">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Buscar por país</label>
                    <input type="text" name="pais" class="form-control" placeholder="Ej: España" value="{{ request('pais') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold">Tipo de viaje</label>
                    <select name="idtipo" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos los tipos</option>
                        @foreach($tipos as $t)
                            <option value="{{ $t->id }}" {{ request('idtipo') == $t->id ? 'selected' : '' }}>
                                {{ $t->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold">Ordenar por</label>
                    <select name="orden" class="form-select" onchange="this.form.submit()">
                        <option value="">Novedades</option>
                        <option value="precio_asc" {{ request('orden') == 'precio_asc' ? 'selected' : '' }}>Precio: Menor a Mayor</option>
                        <option value="precio_desc" {{ request('orden') == 'precio_desc' ? 'selected' : '' }}>Precio: Mayor a Menor</option>
                    </select>
                </div>

                <div class="col-12 text-end">
                    <a href="{{ route('vacaciones.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar filtros</a>
                    <button type="submit" class="btn btn-primary btn-sm">Aplicar buscador</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        @foreach($vacaciones as $v)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="position-relative">
                    @if($v->fotos->count() > 0)
                        <img src="{{ asset($v->fotos->first()->ruta) }}" class="card-img-top" style="height: 220px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                        </div>
                    @endif
                    
                    <span class="badge bg-primary position-absolute top-0 end-0 m-3">
                        {{ $v->tipo->nombre }}
                    </span>
                </div>

                <div class="card-body">
                    <h5 class="card-title">{{ $v->titulo }}</h5>
                    <p class="badge bg-secondary">{{ $v->pais }}</p>
                    <p class="card-text">{{ Str::limit($v->descripcion, 80) }}</p>
                    <h4 class="text-primary">{{ number_format($v->precio, 2) }}€</h4>
                </div>
                <div class="card-footer bg-white border-top-0">
                    <a href="{{ route('vacaciones.show', $v->id) }}" class="btn btn-outline-dark w-100">Ver Oferta</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $vacaciones->appends(request()->query())->links() }}
    </div>
</div>
@endsection