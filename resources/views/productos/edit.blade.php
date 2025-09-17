@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Producto</h2>
    @include('productos._form', ['producto' => $producto])
</div>
@endsection