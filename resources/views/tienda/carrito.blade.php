@extends('layouts.app')

@section('titulo', 'Carrito')

@section('content')
<h1 class="h4 mb-4">🛒 Tu carrito</h1>

@if(empty($lineas))
    <div class="alert alert-info">
        Tu carrito está vacío.
        <a href="{{ url('tienda') }}">Volver a la tienda</a>.
    </div>
@else
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Producto</th>
                <th class="text-center" style="width: 160px;">Cantidad</th>
                <th class="text-end">Importe</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($lineas as $linea)
                <tr>
                    <td>{{ $linea['producto']->nombre }}</td>
                    <td class="text-center">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <form method="POST" action="{{ url('tienda/carrito/decrementar') }}">
                                <input type="hidden" name="producto_id" value="{{ $linea['producto']->id }}">
                                <button type="submit" class="btn btn-sm btn-outline-secondary">−</button>
                            </form>

                            <span class="fw-bold">{{ $linea['cantidad'] }}</span>

                            <form method="POST" action="{{ url('tienda/carrito/agregar') }}">
                                <input type="hidden" name="producto_id" value="{{ $linea['producto']->id }}">
                                <button type="submit" class="btn btn-sm btn-outline-secondary">+</button>
                            </form>
                        </div>
                    </td>
                    <td class="text-end">{{ number_format($linea['importe'], 2) }} €</td>
                    <td class="text-end">
                        <form method="POST" action="{{ url('tienda/carrito/quitar') }}">
                            <input type="hidden" name="producto_id" value="{{ $linea['producto']->id }}">
                            <button class="btn btn-sm btn-link text-danger" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-end">
        <p class="mb-1">Subtotal: {{ number_format($subtotal, 2) }} €</p>
        <p class="mb-1">IVA ({{ $iva * 100 }}%): {{ number_format($subtotal * $iva, 2) }} €</p>
        <p class="h5">Total: {{ number_format($total, 2) }} €</p>
    </div>

    <form method="POST" action="{{ url('tienda/pedido/confirmar') }}" class="text-end">
        <button class="btn btn-success" type="submit">Confirmar pedido</button>
    </form>
@endif

<a href="{{ url('tienda') }}" class="d-inline-block mt-4">← Seguir comprando</a>
@endsection