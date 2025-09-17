@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Platos</h1>
    <a href="{{ route('platos.create') }}" class="btn btn-primary mb-3">Nuevo Plato</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Tipo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($platos as $plato)
            <tr>
                <td>{{ $plato->id }}</td>
                <td>{{ $plato->nombre }}</td>
                <td>{{ $plato->descripcion }}</td>
                <td>S/. {{ number_format($plato->precio, 2) }}</td>
                <td>{{ $plato->categoria->nombre ?? 'Sin categoría' }}</td>
                <td>
                    <a href="{{ route('platos.edit', $plato->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('platos.destroy', $plato->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este plato?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection