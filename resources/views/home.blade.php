@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white overflow-hidden">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-1">¡Bienvenido de nuevo, {{ Auth::user()->name }}!</h2>
                        <p class="mb-0 op-7">¿A dónde nos vamos hoy? Tienes ofertas increíbles esperándote.</p>
                    </div>
                    <div class="d-none d-md-block">
                        <i class="bi bi-airplane-engines" style="font-size: 4rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 text-center p-4">
                <div class="card-body">
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="bi bi-search text-primary fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Explorar Destinos</h5>
                    <p class="text-muted small">Busca entre nuestras más de 30 ofertas exclusivas.</p>
                    <a href="{{ route('vacaciones.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">Ir a Ofertas</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 text-center p-4">
                <div class="card-body">
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="bi bi-person-badge text-success fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Mi Perfil</h5>
                    <p class="text-muted small">Gestiona tus datos personales y tus reservas activas.</p>
                    <a href="{{ route('user.perfil') }}" class="btn btn-outline-success btn-sm rounded-pill px-4">Ver Perfil</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection