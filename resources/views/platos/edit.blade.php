@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Plato</h2>
    <form action="{{ route('platos.update', $plato->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('platos.form')
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection