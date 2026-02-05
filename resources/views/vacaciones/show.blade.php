@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vacaciones.index') }}">Inicio</a></li>
                    <li class="breadcrumb-item active">{{ $vacacion->titulo }}</li>
                </ol>
            </nav>

            <h1 class="display-5 fw-bold">{{ $vacacion->titulo }}</h1>
            <p class="text-muted"><i class="bi bi-geo-alt"></i> {{ $vacacion->pais }} | <strong>{{ $vacacion->tipo->nombre }}</strong></p>
            <hr>
            <p class="lead">{{ $vacacion->descripcion }}</p>

            <div class="my-5 bg-light rounded shadow-sm">
                <h3>Precio: <span class="text-primary">{{ number_format($vacacion->precio, 2) }}€</span></h3>
                
                @auth
                    @if(Auth::user()->hasVerifiedEmail())
                        
                        @php
                            $yaReservado = $vacacion->reservas->where('iduser', Auth::id())->first();
                        @endphp

                        @if($yaReservado)
                            <button type="button" class="btn btn-danger btn-lg px-5" data-bs-toggle="modal" data-bs-target="#modalCancelar">
                                Cancelar Reserva
                            </button>
                        @else
                            <button type="button" class="btn btn-success btn-lg px-5" data-bs-toggle="modal" data-bs-target="#modalReserva">
                                Reservar ahora
                            </button>
                        @endif

                    @else
                        <div class="alert alert-warning">Debes <a href="{{ route('verification.notice') }}">verificar tu email</a> para poder reservar.</div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Inicia sesión para reservar</a>
                @endauth
            </div>

            <div class="modal fade" id="modalReserva" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">Confirmar Reserva</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>¿Estás seguro de que deseas reservar <strong>{{ $vacacion->titulo }}</strong>?</p>
                            <p class="text-muted">Una vez confirmada, podrás gestionar tu viaje y dejar comentarios.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <form action="{{ route('reserva.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="idvacacion" value="{{ $vacacion->id }}">
                                <button type="submit" class="btn btn-success">Confirmar Reserva</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalCancelar" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Cancelar Reserva</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>¿Realmente deseas cancelar tu reserva para <strong>{{ $vacacion->titulo }}</strong>?</p>
                            <div class="alert alert-warning">
                                <strong>Atención:</strong> Si has escrito algún comentario sobre este viaje, <strong>se borrará automáticamente</strong> al cancelar la reserva.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, mantener reserva</button>
                            <form action="{{ route('reserva.destroy') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="idvacacion" value="{{ $vacacion->id }}">
                                <button type="submit" class="btn btn-danger">Sí, cancelar ahora</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <h4 class="mb-4">Comentarios de viajeros</h4>
            @forelse($vacacion->comentarios as $c)
                <div class="card mb-3 border-0 border-start border-4 border-primary shadow-sm">
                    <div class="card-body">
                        <p class="mb-1">{{ $c->texto }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Publicado por <strong>{{ $c->user->name }}</strong></small>
                            
                            <div class="d-flex align-items-center">
                                @if(Auth::id() == $c->iduser)
                                    <a href="{{ route('comentario.edit', $c->id) }}" class="btn btn-sm btn-link text-warning text-decoration-none me-2">
                                        <i class="bi bi-pencil"></i> Editar
                                    </a>
                                @endif

                                @auth
                                    @if(Auth::user()->rol == 'admin' || Auth::user()->rol == 'advanced')
                                        <form action="{{ route('comentario.destroy', $c->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0">
                                                <i class="bi bi-trash"></i> Borrar
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted italic">Aún no hay comentarios. ¡Sé el primero en reservar y opinar!</p>
            @endforelse

            @auth
                <div class="card mt-5">
                    <div class="card-header">Deja tu comentario</div>
                    <div class="card-body">
                        <form action="{{ route('comentario.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="idvacacion" value="{{ $vacacion->id }}">
                            <div class="mb-3">
                                <textarea name="texto" class="form-control" rows="3" placeholder="Cuéntanos tu experiencia..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-dark">Publicar Comentario</button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>

        <div class="col-md-4">
            <h4 class="mb-3">Galería</h4>
            <div class="row g-2">
                @forelse($vacacion->fotos as $foto)
                    <div class="col-12 mb-2">
                        <img src="{{ asset($foto->ruta) }}" class="img-fluid rounded shadow-sm border" style="width: 100%; height: 250px; object-fit: cover;">
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center py-5">
                            <i class="bi bi-camera text-muted fs-1"></i>
                            <p class="text-muted mt-2">No hay fotos disponibles para este viaje.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection