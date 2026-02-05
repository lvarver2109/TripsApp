@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header fw-bold text-danger">Verificación Necesaria</div>
                <div class="card-body">
                    <p>Antes de reservar tus vacaciones, debes verificar tu cuenta a través del correo electrónico que te enviamos.</p>
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">Haz clic aquí para solicitar otro enlace</button>.
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection