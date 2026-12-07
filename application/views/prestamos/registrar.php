<<<<<<< HEAD
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="h4 fw-bold mb-0"><i class="bi bi-plus-circle text-tecnm me-2"></i>Registrar Nuevo Préstamo</h2>
    <a href="<?php echo site_url('prestamos'); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Volver al listado
    </a>
</div>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger" role="alert"><?php echo validation_errors('<div>', '</div>'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-4">
        <?php echo form_open('prestamos/registrar'); ?>
            <div class="mb-3">
                <label for="id_equipo" class="form-label fw-semibold">Equipo disponible</label>
                <select class="form-select" id="id_equipo" name="id_equipo" required>
                    <option value="">-- Selecciona un equipo disponible --</option>
                    <?php foreach ($equipos_disponibles as $eq): ?>
                        <option value="<?php echo (int) $eq['id_equipo']; ?>" <?php echo set_select('id_equipo', $eq['id_equipo']); ?>>
                            <?php echo htmlspecialchars($eq['codigo_inventario'] . ' - ' . $eq['nombre_equipo'] . ' (' . $eq['categoria'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($equipos_disponibles)): ?>
                    <div class="form-text text-danger">No hay equipos con estado "disponible" en este momento.</div>
                <?php endif; ?>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="no_control" class="form-label fw-semibold">Número de control</label>
                    <input type="text" class="form-control" id="no_control" name="no_control" value="<?php echo set_value('no_control'); ?>" placeholder="Ej. 21120455" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="nombre_solicitante" class="form-label fw-semibold">Nombre del solicitante</label>
                    <input type="text" class="form-control" id="nombre_solicitante" name="nombre_solicitante" value="<?php echo set_value('nombre_solicitante'); ?>" placeholder="Nombre completo" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="fecha_prestamo" class="form-label fw-semibold">Fecha y hora de préstamo</label>
                    <input type="datetime-local" class="form-control" id="fecha_prestamo" name="fecha_prestamo" value="<?php echo set_value('fecha_prestamo', date('Y-m-d\TH:i')); ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="fecha_devolucion_estimada" class="form-label fw-semibold">Fecha y hora de devolución estimada</label>
                    <input type="datetime-local" class="form-control" id="fecha_devolucion_estimada" name="fecha_devolucion_estimada" value="<?php echo set_value('fecha_devolucion_estimada'); ?>" required>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-tecnm">
                    <i class="bi bi-check-lg me-1"></i> Registrar préstamo
                </button>
                <a href="<?php echo site_url('prestamos'); ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
=======
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Préstamo - Laboratorio TecNM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f6f8; color: #222; }
        .contenedor { max-width: 820px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .nav { margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #e2e5ea; }
        .nav a { margin-right: 14px; text-decoration: none; color: #0b5ed7; font-weight: bold; }
        .campo { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="datetime-local"], select { width: 100%; padding: 8px 10px; border: 1px solid #c5ccd6; border-radius: 4px; box-sizing: border-box; }
        button { background: #0b5ed7; color: #fff; border: none; padding: 10px 18px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #094db1; }
        .alerta-error { background: #fdecea; color: #9b1c1c; border: 1px solid #f5c2c7; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .alerta-exito { background: #e8f5e9; color: #1e6b34; border: 1px solid #badbcc; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
    </style>
</head>
<body>
<div class="contenedor">
    <div class="nav">
        <a href="<?php echo site_url('equipos/alta'); ?>">Alta de Equipos</a>
        <a href="<?php echo site_url('prestamos/registrar'); ?>">Registrar Préstamo</a>
        <a href="<?php echo site_url('prestamos/procesar_devolucion'); ?>">Devoluciones</a>
        <a href="<?php echo site_url('reportes/prestamos'); ?>">Reportes</a>
    </div>

    <h2>Registro de Préstamo de Equipo</h2>

    <?php if ($this->session->flashdata('exito')): ?>
        <div class="alerta-exito"><?php echo $this->session->flashdata('exito'); ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alerta-error"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <?php if (validation_errors()): ?>
        <div class="alerta-error"><?php echo validation_errors(); ?></div>
    <?php endif; ?>

    <?php echo form_open('prestamos/registrar'); ?>
        <div class="campo">
            <label for="id_equipo">Equipo disponible</label>
            <select id="id_equipo" name="id_equipo">
                <option value="">-- Selecciona un equipo disponible --</option>
                <?php foreach ($equipos_disponibles as $eq): ?>
                    <option value="<?php echo (int) $eq['id_equipo']; ?>" <?php echo set_select('id_equipo', $eq['id_equipo']); ?>>
                        <?php echo htmlspecialchars($eq['codigo_inventario'] . ' - ' . $eq['nombre_equipo'] . ' (' . $eq['categoria'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (empty($equipos_disponibles)): ?>
                <small style="color:#9b1c1c;">No hay equipos con estado "disponible" en este momento.</small>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="no_control">Número de control</label>
            <input type="text" id="no_control" name="no_control" value="<?php echo set_value('no_control'); ?>" placeholder="Ej. 21120455">
        </div>

        <div class="campo">
            <label for="nombre_solicitante">Nombre del solicitante</label>
            <input type="text" id="nombre_solicitante" name="nombre_solicitante" value="<?php echo set_value('nombre_solicitante'); ?>" placeholder="Nombre completo">
        </div>

        <div class="campo">
            <label for="fecha_prestamo">Fecha y hora de préstamo</label>
            <input type="datetime-local" id="fecha_prestamo" name="fecha_prestamo" value="<?php echo set_value('fecha_prestamo', date('Y-m-d\TH:i')); ?>">
        </div>

        <div class="campo">
            <label for="fecha_devolucion_estimada">Fecha y hora de devolución estimada</label>
            <input type="datetime-local" id="fecha_devolucion_estimada" name="fecha_devolucion_estimada" value="<?php echo set_value('fecha_devolucion_estimada'); ?>">
        </div>

        <button type="submit">Registrar préstamo</button>
    <?php echo form_close(); ?>
</div>
</body>
</html>
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
