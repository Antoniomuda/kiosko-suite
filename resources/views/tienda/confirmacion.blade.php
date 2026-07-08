@extends('layouts.app')

@section('titulo', 'Pedido confirmado')

@section('content')
<div class="alert alert-success">
    <h1 class="h5">✅ Pedido confirmado</h1>
    <p class="mb-0">Número de pedido: <strong>#{{ $pedidoId }}</strong></p>
</div>

<a href="{{ url('tienda') }}" class="btn btn-outline-primary">Volver a la tienda</a>
@endsection