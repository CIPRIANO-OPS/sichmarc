@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Registrar Nueva Entrega</h2>
    <form action="{{ route('entregas.store') }}" method="POST" class="mt-4">
        @csrf
        @include('entregas.form')
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('entregas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection