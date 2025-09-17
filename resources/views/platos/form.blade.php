<!-- form.blade.php -->
<div class="mb-3">
    <label for="idcategoriaplatos" class="form-label">Categoría</label>
    <input type="number" name="idcategoriaplatos" class="form-control" value="{{ old('idcategoriaplatos', $plato->idcategoriaplatos ?? '') }}">
</div>
<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $plato->nombre ?? '') }}">
</div>
<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción</label>
    <textarea name="descripcion" class="form-control">{{ old('descripcion', $plato->descripcion ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label for="precio" class="form-label">Precio</label>
    <input type="text" name="precio" class="form-control" value="{{ old('precio', $plato->precio ?? '') }}">
</div>
<div class="mb-3">
    <label for="tipo" class="form-label">Tipo</label>
    <input type="text" name="tipo" class="form-control" value="{{ old('tipo', $plato->tipo ?? '') }}">
</div>