@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Mesa</h1>

    <form action="{{ route('mesas.update', $mesa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select name="estado" id="estado" class="form-select">
                <option value="libre" {{ $mesa->estado == 'libre' ? 'selected' : '' }}>Libre</option>
                <option value="ocupada" {{ $mesa->estado == 'ocupada' ? 'selected' : '' }}>Ocupada</option>
                <option value="reservada" {{ $mesa->estado == 'reservada' ? 'selected' : '' }}>Reservada</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="numero" class="form-label">Número de Mesa</label>
            <input type="number" name="numero" id="numero" class="form-control" value="{{ $mesa->numero }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('mesas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection