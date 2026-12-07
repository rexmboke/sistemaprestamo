<<<<<<< HEAD
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-box-arrow-in-left text-tecnm me-2"></i>Procesar Devoluciones</h2>
        <p class="text-muted small mb-0">Registra la entrega de equipos con préstamos activos</p>
    </div>
    <a href="<?php echo site_url('prestamos'); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-list-ul me-1"></i> Ver todos los préstamos
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Equipo</th>
                    <th>Solicitante</th>
                    <th>Préstamo</th>
                    <th>Devolución estimada</th>
                    <th class="text-end pe-3">Falla y acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($prestamos_activos)): ?>
                    <?php foreach ($prestamos_activos as $p): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold"><?php echo htmlspecialchars($p['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($p['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td>
                                <div class="fw-medium"><?php echo htmlspecialchars($p['nombre_solicitante'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted">No. control: <?php echo htmlspecialchars($p['no_control'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td class="small"><?php echo htmlspecialchars($p['fecha_prestamo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="small"><?php echo htmlspecialchars($p['fecha_devolucion_estimada'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-end pe-3">
                                <?php echo form_open('prestamos/procesar_devolucion', ['class' => 'd-inline-flex align-items-center gap-3 flex-wrap justify-content-end']); ?>
                                    <input type="hidden" name="id_prestamo" value="<?php echo (int) $p['id_prestamo']; ?>">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="checkbox" name="reporta_falla" value="1" id="falla_<?php echo (int) $p['id_prestamo']; ?>">
                                        <label class="form-check-label small" for="falla_<?php echo (int) $p['id_prestamo']; ?>">Reporta falla</label>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-check2-circle me-1"></i> Devolver
                                    </button>
                                <?php echo form_close(); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-check-circle fs-3 d-block mb-1 text-success"></i>
                            No hay préstamos activos pendientes de devolución.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
=======
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Procesar Devolución - Laboratorio TecNM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f6f8; color: #222; }
        .contenedor { max-width: 960px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .nav { margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #e2e5ea; }
        .nav a { margin-right: 14px; text-decoration: none; color: #0b5ed7; font-weight: bold; }
        .alerta-error { background: #fdecea; color: #9b1c1c; border: 1px solid #f5c2c7; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .alerta-exito { background: #e8f5e9; color: #1e6b34; border: 1px solid #badbcc; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #dce1e7; padding: 8px 10px; text-align: left; }
        th { background: #eef2f7; }
        button { background: #198754; color: #fff; border: none; padding: 7px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #146c43; }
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

    <h2>Procesar Devolución de Préstamos Activos</h2>

    <?php if ($this->session->flashdata('exito')): ?>
        <div class="alerta-exito"><?php echo $this->session->flashdata('exito'); ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alerta-error"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Equipo</th>
                <th>Solicitante</th>
                <th>Préstamo</th>
                <th>Devolución estimada</th>
                <th>Falla y acción</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($prestamos_activos)): ?>
                <?php foreach ($prestamos_activos as $p): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($p['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                            <?php echo htmlspecialchars($p['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($p['nombre_solicitante'], ENT_QUOTES, 'UTF-8'); ?><br>
                            <small>No. control: <?php echo htmlspecialchars($p['no_control'], ENT_QUOTES, 'UTF-8'); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($p['fecha_prestamo'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($p['fecha_devolucion_estimada'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <?php echo form_open('prestamos/procesar_devolucion'); ?>
                                <input type="hidden" name="id_prestamo" value="<?php echo (int) $p['id_prestamo']; ?>">
                                <label style="display:inline-block; margin-right:8px; font-weight:normal;">
                                    <input type="checkbox" name="reporta_falla" value="1"> Reporta falla
                                </label>
                                <button type="submit">Devolver</button>
                            <?php echo form_close(); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No hay préstamos activos pendientes de devolución.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
