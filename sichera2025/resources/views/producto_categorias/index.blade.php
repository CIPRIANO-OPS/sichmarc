@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Categorías de Productos</h2>
    <a href="{{ route('producto_categorias.create') }}" class="btn btn-primary mb-3">Nueva Categoría</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categorias as $cat)
            <tr>
                <td>{{ $cat->nombre }}</td>
                <td>
                    <span class="badge bg-{{ $cat->estado ? 'success' : 'secondary' }}">
                        {{ $cat->estado ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('producto_categorias.edit', $cat->id) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('producto_categorias.destroy', $cat->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection