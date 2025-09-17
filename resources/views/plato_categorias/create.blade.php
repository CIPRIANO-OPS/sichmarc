@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Crear Categoría</h2>
    <form action="{{ route('plato_categorias.store') }}" method="POST">
        @csrf
        @include('plato_categorias._form')
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>
@endsection