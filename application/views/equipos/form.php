<?php
    $es_edicion = ($modo === 'editar' && !empty($equipo));
    $accion = $es_edicion ? 'equipos/editar/' . (int) $equipo['id_equipo'] : 'equipos/crear';
    $val_codigo = set_value('codigo_inventario', $es_edicion ? $equipo['codigo_inventario'] : '');
    $val_nombre = set_value('nombre_equipo', $es_edicion ? $equipo['nombre_equipo'] : '');
    $val_categoria = set_value('categoria', $es_edicion ? $equipo['categoria'] : '');
    $val_estado = set_value('estado', $es_edicion ? $equipo['estado'] : 'disponible');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0">
            <i class="bi bi-<?php echo $es_edicion ? 'pencil-square' : 'plus-circle'; ?> text-tecnm me-2"></i>
            <?php echo $es_edicion ? 'Editar Equipo #' . (int) $equipo['id_equipo'] : 'Registrar Nuevo Equipo'; ?>
        </h2>
    </div>
    <a href="<?php echo site_url('equipos'); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Volver al listado
    </a>
</div>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger" role="alert"><?php echo validation_errors('<div>', '</div>'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-4">
        <?php echo form_open($accion); ?>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="codigo_inventario" class="form-label fw-semibold">Código de inventario</label>
                    <input type="text" class="form-control" id="codigo_inventario" name="codigo_inventario"
                           value="<?php echo htmlspecialchars($val_codigo, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Ej. LAB-LAP-002" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="nombre_equipo" class="form-label fw-semibold">Nombre del equipo</label>
                    <input type="text" class="form-control" id="nombre_equipo" name="nombre_equipo"
                           value="<?php echo htmlspecialchars($val_nombre, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Ej. Laptop Dell Latitude 5420" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="categoria" class="form-label fw-semibold">Categoría</label>
                    <input type="text" class="form-control" id="categoria" name="categoria" list="lista_categorias"
                           value="<?php echo htmlspecialchars($val_categoria, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Ej. Laptop, Proyector, Multímetro" required>
                    <datalist id="lista_categorias">
                        <option value="Laptop">
                        <option value="Proyector">
                        <option value="Multímetro">
                        <option value="Osciloscopio">
                        <option value="Fuente de poder">
                        <option value="Kit Arduino">
                    </datalist>
                </div>

                <div class="col-12 col-md-6">
                    <label for="estado" class="form-label fw-semibold">Estado</label>
                    <select class="form-select" id="estado" name="estado" required>
                        <option value="disponible" <?php echo ($val_estado === 'disponible') ? 'selected' : ''; ?>>Disponible</option>
                        <option value="prestado" <?php echo ($val_estado === 'prestado') ? 'selected' : ''; ?>>Prestado</option>
                        <option value="mantenimiento" <?php echo ($val_estado === 'mantenimiento') ? 'selected' : ''; ?>>Mantenimiento</option>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-tecnm">
                    <i class="bi bi-check-lg me-1"></i> <?php echo $es_edicion ? 'Actualizar equipo' : 'Guardar equipo'; ?>
                </button>
                <a href="<?php echo site_url('equipos'); ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
