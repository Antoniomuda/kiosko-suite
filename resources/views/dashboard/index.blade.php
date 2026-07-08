@extends('layouts.app')

@section('titulo', 'Dashboard')

@section('content')
<h1 class="h4 mb-4">Panel de control</h1>

@if(App\Core\Auth::esSuperadmin())
    <div class="alert alert-success">
        Vista <strong>Superadmin</strong>: aquí irá la gestión global de empresas,
        kioskos, usuarios y licencias.
    </div>
@elseif(App\Core\Auth::esEmpresa())
    <div class="alert alert-primary">
        Vista <strong>Empresa</strong>: aquí irán tus kioskos, estadísticas
        (hoy / semana / mes) y la gestión de tus trabajadores.
    </div>
@else
    <div class="alert alert-warning">
        Vista <strong>Local</strong>: aquí irán las estadísticas y facturación
        de tu kiosko asignado (solo hoy y esta semana).
    </div>
@endif

<p class="text-muted small">
    Próximo paso: aquí se listarán las apps contratadas por la empresa y,
    para el rol empresa, el selector de "app activa" por kiosko.
</p>

<a href="{{ url('tienda') }}" class="btn btn-outline-secondary btn-sm">🛍️ Ver Tienda (demo)</a>
@endsection
