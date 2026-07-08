@extends('layouts.app')

@section('titulo', 'Tienda')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0">🛍️ Tienda</h1>
    <a href="{{ url('tienda/carrito') }}" class="btn btn-primary">
        🛒 Carrito ({{ $unidadesEnCarrito }})
    </a>
</div>

@foreach($categorias as $categoria)
    <h2 class="h6 text-muted mt-4">
        {{ $categoria->emoji }} {{ $categoria->nombre }}
    </h2>

    <div class="row g-3">
        @foreach($productosPorCategoria[$categoria->id] as $producto)
            @php $cantidad = $cantidadesEnCarrito[$producto->id] ?? 0; @endphp
            <div class="col-md-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h6 card-title">{{ $producto->nombre }}</h3>
                        <p class="card-text text-primary fw-bold">
                            {{ number_format($producto->precio, 2) }} €
                        </p>

                        <div class="mt-auto">
                            @if($cantidad > 0)
                                <div class="d-flex align-items-center justify-content-between">
                                    <form method="POST" action="{{ url('tienda/carrito/decrementar') }}">
                                        <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">−</button>
                                    </form>

                                    <span class="fw-bold">{{ $cantidad }}</span>

                                    <form method="POST" action="{{ url('tienda/carrito/agregar') }}">
                                        <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">+</button>
                                    </form>
                                </div>
                            @else
                                <form method="POST" action="{{ url('tienda/carrito/agregar') }}">
                                    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                                        Añadir al carrito
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endforeach
@endsection