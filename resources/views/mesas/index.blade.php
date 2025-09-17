@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Listado de Mesas</h1>

    <a href="{{ route('mesas.create') }}" class="btn btn-primary mb-3">Nueva Mesa</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Estado</th>
                <th>Número</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mesas as $mesa)
                <tr>
                    <td>{{ $mesa->id }}</td>
                    <td>
                        @php
                            $estadoClass = match($mesa->estado) {
                                'libre' => 'success',
                                'ocupada' => 'danger',
                                'reservada' => 'warning',
                                default => 'secondary',
                            };
                        @endphp
                        <span class="badge bg-{{ $estadoClass }}">
                            {{ ucfirst($mesa->estado) }}
                        </span>
                    </td>
                    <td>{{ $mesa->numero }}</td>
                    <td>
                        <a href="{{ route('mesas.edit', $mesa->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('mesas.destroy', $mesa->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta mesa?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection