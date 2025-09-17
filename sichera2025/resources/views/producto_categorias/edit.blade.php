@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Categoría de Producto</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('producto_categorias.update', $producto_categoria->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $producto_categoria->nombre) }}" required>
        </div>

        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select name="estado" class="form-select" required>
                <option value="1" {{ old('estado', $producto_categoria->estado) == '1' ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ old('estado', $producto_categoria->estado) == '0' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('producto_categorias.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection