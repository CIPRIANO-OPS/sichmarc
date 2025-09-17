@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detalle de Venta</h2>
    <ul class="list-group">
        <li class="list-group-item"><strong>Cliente:</strong> {{ $venta->nombreCliente }}</li>
        <li class="list-group-item"><strong>Total:</strong> S/. {{ number_format($venta->total, 2) }}</li>
        <li class="list-group-item"><strong>Fecha:</strong> {{ $venta->fecha }}</li>
        <li class="list-group-item"><strong>Total Grabado:</strong> S/. {{ number_format($venta->totalgrabado, 2) }}</li>
    </ul>
    <a href="{{ route('ventas.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>
@endsection