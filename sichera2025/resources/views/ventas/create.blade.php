@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Crear Venta</h2>
    <form action="{{ route('ventas.store') }}" method="POST">
        @include('ventas.form')
    </form>
</div>
@endsection