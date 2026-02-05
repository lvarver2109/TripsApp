@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center shadow" style="width: 100px; height: 100px;">
                            <i class="mb-2 bi bi-person-fill text-white" style="font-size: 4rem;"></i>
                        </div>
                    </div>
                    <h4>{{ $user->name }}</h4>
                    <p class="text-muted">{{ $user->email }}</p>
                    <hr>
                    <p class="small text-muted">Miembro desde: {{ $user->created_at->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <h3 class="mb-4">Mis Reservas</h3>
            @if($user->reservas->count() > 0)
                <div class="list-group shadow-sm">
                    @foreach($user->reservas as $reserva)
                        <a href="{{ route('vacaciones.show', $reserva->vacacion->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $reserva->vacacion->titulo }}</h6>
                                <small class="text-muted">{{ $reserva->vacacion->pais }} - Reservado el {{ $reserva->created_at->format('d/m/Y') }}</small>
                            </div>
                            <span class="badge bg-primary rounded-pill">{{ number_format($reserva->vacacion->precio, 2) }}€</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="alert alert-primary">Aún no tienes ninguna reserva. <a href="{{ route('vacaciones.index') }}">¡Explora nuestros viajes!</a></div>
            @endif
        </div>
    </div>
</div>
@endsection