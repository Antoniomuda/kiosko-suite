<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'KioskoSuite')</title>
    <link href="{{ url('assets/vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/shared/css/app.css') }}" rel="stylesheet">
</head>
<body>

@if(App\Core\Auth::comprobado())
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand mb-0 h1">KioskoSuite</span>
    <div class="d-flex align-items-center gap-3">
        <span class="text-light small">
            {{ App\Core\Auth::usuarioActual()['usuario'] }}
            <span class="badge bg-secondary">{{ App\Core\Auth::rol() }}</span>
        </span>
        <form method="POST" action="{{ url('logout') }}" class="mb-0">
            <button class="btn btn-sm btn-outline-light" type="submit">Salir</button>
        </form>
    </div>
</nav>
@endif

<main class="container py-4">
    @yield('content')
</main>

<script src="{{ url('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
