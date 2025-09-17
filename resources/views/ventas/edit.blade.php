@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Venta</h2>
    <form action="{{ route('ventas.update', $venta->id) }}" method="POST">
        @include('ventas.form', ['venta' => $venta])
    </form>
</div>
@endsection