@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Entrega</h2>
    <form action="{{ route('entregas.update', $entrega->id) }}" method="POST" class="mt-4">
        @csrf
        @method('PUT')
        @include('entregas.form')
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('entregas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection