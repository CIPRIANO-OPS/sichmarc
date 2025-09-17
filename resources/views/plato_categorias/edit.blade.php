<!-- edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Categoría</h2>
    <form action="{{ route('plato_categorias.update', $platoCategoria->id) }}" method="POST">
        @csrf @method('PUT')
        @include('plato_categorias._form')
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection