@php
    $modo = isset($producto) ? 'Editar' : 'Crear';
@endphp

<form action="{{ isset($producto) ? route('productos.update', $producto) : route('productos.store') }}" method="POST">
    @csrf
    @if(isset($producto))
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="idProducto" class="form-label">ID Producto</label>
        <input type="text" name="idProducto" class="form-control @error('idProducto') is-invalid @enderror"
               value="{{ old('idProducto', $producto->idProducto ?? '') }}">
        @error('idProducto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $producto->nombre ?? '') }}">
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="codigobarra" class="form-label">Código de Barra</label>
        <input type="text" name="codigobarra" class="form-control @error('codigobarra') is-invalid @enderror"
               value="{{ old('codigobarra', $producto->codigobarra ?? '') }}">
        @error('codigobarra')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="pventa" class="form-label">Precio Venta</label>
            <input type="number" step="0.01" name="pventa" class="form-control @error('pventa') is-invalid @enderror"
                   value="{{ old('pventa', $producto->pventa ?? '') }}">
            @error('pventa')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="pcompra" class="form-label">Precio Compra</label>
            <input type="number" step="0.01" name="pcompra" class="form-control @error('pcompra') is-invalid @enderror"
                   value="{{ old('pcompra', $producto->pcompra ?? '') }}">
            @error('pcompra')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="stock" class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
               value="{{ old('stock', $producto->stock ?? '') }}">
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">{{ $modo }} Producto</button>
    <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>