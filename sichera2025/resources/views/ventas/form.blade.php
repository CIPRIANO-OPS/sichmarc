@csrf
@if(isset($venta))
    @method('PUT')
@endif

<div class="mb-3">
    <label for="nombreCliente" class="form-label">Nombre del Cliente</label>
    <input type="text" name="nombreCliente" class="form-control" value="{{ old('nombreCliente', $venta->nombreCliente ?? '') }}">
</div>

<div class="mb-3">
    <label for="total" class="form-label">Total</label>
    <input type="number" step="0.01" name="total" class="form-control" value="{{ old('total', $venta->total ?? '') }}">
</div>

<div class="mb-3">
    <label for="fecha" class="form-label">Fecha</label>
    <input type="datetime-local" name="fecha" class="form-control" value="{{ old('fecha', isset($venta) ? \Carbon\Carbon::parse($venta->fecha)->format('Y-m-d\TH:i') : '') }}">
</div>

<button type="submit" class="btn btn-success">Guardar</button>
<a href="{{ route('ventas.index') }}" class="btn btn-secondary">Cancelar</a>