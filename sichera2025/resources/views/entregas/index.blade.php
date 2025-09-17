@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Listado de Entregas</h2>
    <a href="{{ route('entregas.create') }}" class="btn btn-primary mb-3">Nueva Entrega</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Comanda</th>
                <th>ID Cliente</th>
                <th>Estado</th>
                <th>Dirección</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entregas as $entrega)
            <tr>
                <td>{{ $entrega->idcomanda }}</td>
                <td>{{ $entrega->idcliente }}</td>
                <td>{{ $entrega->estado }}</td>
                <td>{{ $entrega->direccion }}</td>
                <td>S/. {{ $entrega->precio }}</td>
                <td>
                    <a href="{{ route('entregas.edit', $entrega->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('entregas.destroy', $entrega->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection