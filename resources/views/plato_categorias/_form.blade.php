<div class="mb-3">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $platoCategoria->nombre ?? '') }}" required>
</div>
<div class="mb-3">
    <label for="estado" class="form-label">Estado</label>
    <select name="estado" class="form-select">
        <option value="1" {{ (old('estado', $platoCategoria->estado ?? '') == 1) ? 'selected' : '' }}>Activo</option>
        <option value="0" {{ (old('estado', $platoCategoria->estado ?? '') == 0) ? 'selected' : '' }}>Inactivo</option>
    </select>
</div>