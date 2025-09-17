<div class="mb-3">
    <label for="idcomanda" class="form-label">ID Comanda</label>
    <input type="number" name="idcomanda" id="idcomanda" class="form-control" value="{{ old('idcomanda', $entrega->idcomanda ?? '') }}">
</div>
<div class="mb-3">
    <label for="idcliente" class="form-label">ID Cliente</label>
    <input type="number" name="idcliente" id="idcliente" class="form-control" value="{{ old('idcliente', $entrega->idcliente ?? '') }}">
</div>
<div class="mb-3">
    <label for="estado" class="form-label">Estado</label>
    <input type="text" name="estado" id="estado" class="form-control" value="{{ old('estado', $entrega->estado ?? '') }}">
</div>
<div class="mb-3">
    <label for="direccion" class="form-label">Dirección</label>
    <input type="text" name="direccion" id="direccion" class="form-control" value="{{ old('direccion', $entrega->direccion ?? '') }}">
</div>
<div class="mb-3">
    <label for="precio" class="form-label">Precio</label>
    <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="{{ old('precio', $entrega->precio ?? '') }}">
</div>