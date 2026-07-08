@extends('layouts.app')

@section('titulo', 'Tienda')

@section('content')
<h1 class="h4 mb-4">🛍️ Tienda</h1>

@foreach($categorias as $categoria)
    <h2 class="h6 text-muted mt-4">
        {{ $categoria->emoji }} {{ $categoria->nombre }}
    </h2>

    <div class="row g-3">
        @foreach($productosPorCategoria[$categoria->id] as $producto)
            <div class="col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="h6 card-title">{{ $producto->nombre }}</h3>
                        <p class="card-text text-primary fw-bold">
                            {{ number_format($producto->precio, 2) }} €
                        </p>
                        <button class="btn btn-sm btn-outline-primary w-100" disabled>
                            Añadir al carrito (próximamente)
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endforeach

<p class="text-muted small mt-4">
    IVA aplicable a esta app: {{ $iva * 100 }}%. El carrito y la confirmación
    del pedido se añadirán en el siguiente paso.
</p>
@endsection
