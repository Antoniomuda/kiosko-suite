@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <h1 class="h4 mb-4 text-center">KioskoSuite</h1>

        @if(!empty($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif

        <form method="POST" action="{{ url('login') }}">
            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" name="usuario" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</div>
@endsection
