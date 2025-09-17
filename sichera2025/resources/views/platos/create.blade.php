@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Crear Plato</h2>
    <form action="{{ route('platos.store') }}" method="POST">
        @csrf
        @include('platos.form')
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>
@endsection