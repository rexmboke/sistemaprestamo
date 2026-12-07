<<<<<<< HEAD
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-bar-chart-line text-tecnm me-2"></i>Reporte de Préstamos de Equipo</h2>
        <p class="text-muted small mb-0">Filtra el historial de préstamos e imprime el reporte</p>
    </div>
    <button type="button" class="btn btn-dark no-print" onclick="window.print();">
        <i class="bi bi-printer me-1"></i> Imprimir reporte
    </button>
</div>

<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="get" action="<?php echo site_url('reportes/prestamos'); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-lg-2">
                <label for="fecha_inicio" class="form-label small fw-semibold">Fecha inicio</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="<?php echo htmlspecialchars((string) $filtros['fecha_inicio'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="col-12 col-sm-6 col-lg-2">
                <label for="fecha_fin" class="form-label small fw-semibold">Fecha fin</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="<?php echo htmlspecialchars((string) $filtros['fecha_fin'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="solicitante" class="form-label small fw-semibold">Solicitante / No. control</label>
                <input type="text" class="form-control" id="solicitante" name="solicitante" value="<?php echo htmlspecialchars((string) $filtros['solicitante'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nombre o matrícula">
            </div>

            <div class="col-12 col-sm-6 col-lg-2">
                <label for="estatus" class="form-label small fw-semibold">Estatus</label>
                <select class="form-select" id="estatus" name="estatus">
                    <option value="">Todos</option>
                    <option value="activo" <?php echo ($filtros['estatus'] === 'activo') ? 'selected' : ''; ?>>Activo</option>
                    <option value="devuelto" <?php echo ($filtros['estatus'] === 'devuelto') ? 'selected' : ''; ?>>Devuelto</option>
                    <option value="retrasado" <?php echo ($filtros['estatus'] === 'retrasado') ? 'selected' : ''; ?>>Retrasado</option>
                </select>
            </div>

            <div class="col-12 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-tecnm flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filtrar
                </button>
                <a href="<?php echo site_url('reportes/prestamos'); ?>" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <div class="card border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Total de préstamos consultados</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?php echo (int) $total_registros; ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card border-start border-4 border-danger h-100">
            <div class="card-body">
                <div class="text-danger small fw-semibold">Indicador de devoluciones tardías</div>
                <div class="fs-3 fw-bold text-danger mt-1"><?php echo (int) $devoluciones_tardias; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Equipo</th>
                    <th>Solicitante</th>
                    <th>Fecha préstamo</th>
                    <th>Estimada</th>
                    <th>Devolución real</th>
                    <th>Estatus</th>
                    <th class="pe-3">Indicador tardía</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($prestamos)): ?>
                    <?php foreach ($prestamos as $row): ?>
                        <?php
                            $clase_est = 'text-bg-secondary';
                            if ($row['estatus_prestamo'] === 'activo') $clase_est = 'text-bg-primary';
                            elseif ($row['estatus_prestamo'] === 'devuelto') $clase_est = 'text-bg-success';
                            elseif ($row['estatus_prestamo'] === 'retrasado') $clase_est = 'text-bg-danger';
                        ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold"><?php echo htmlspecialchars($row['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($row['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td>
                                <div class="fw-medium"><?php echo htmlspecialchars($row['nombre_solicitante'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <small class="text-muted">No. control: <?php echo htmlspecialchars($row['no_control'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td class="small"><?php echo htmlspecialchars($row['fecha_prestamo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="small"><?php echo htmlspecialchars($row['fecha_devolucion_estimada'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="small"><?php echo !empty($row['fecha_devolucion_real']) ? htmlspecialchars($row['fecha_devolucion_real'], ENT_QUOTES, 'UTF-8') : '<span class="text-muted">Pendiente</span>'; ?></td>
                            <td><span class="badge <?php echo $clase_est; ?> text-capitalize"><?php echo htmlspecialchars($row['estatus_prestamo'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td class="pe-3">
                                <?php if (!empty($row['devolucion_tardia'])): ?>
                                    <span class="badge text-bg-danger">Devolución tardía</span>
                                <?php else: ?>
                                    <span class="badge text-bg-success">A tiempo / Sin retraso</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            No se encontraron préstamos con los filtros seleccionados.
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
    <title>Reporte de Préstamos - Laboratorio TecNM</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f6f8; color: #222; }
        .contenedor { max-width: 1060px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .nav { margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #e2e5ea; }
        .nav a { margin-right: 14px; text-decoration: none; color: #0b5ed7; font-weight: bold; }
        .filtros { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; background: #f8fafc; padding: 14px; border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 18px; }
        .campo label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; }
        .campo input, .campo select { width: 100%; padding: 7px 9px; border: 1px solid #c5ccd6; border-radius: 4px; box-sizing: border-box; }
        .acciones-filtros { display: flex; gap: 10px; align-items: end; flex-wrap: wrap; }
        button, .btn-secundario { background: #0b5ed7; color: #fff; border: none; padding: 9px 14px; border-radius: 4px; cursor: pointer; font-weight: bold; text-decoration: none; font-size: 14px; }
        button:hover, .btn-secundario:hover { background: #094db1; }
        .btn-imprimir { background: #334155; }
        .btn-imprimir:hover { background: #1e293b; }
        .resumen { display: flex; gap: 16px; margin-bottom: 18px; flex-wrap: wrap; }
        .tarjeta { flex: 1; min-width: 220px; padding: 14px; border-radius: 6px; border: 1px solid #dce1e7; background: #f8fafc; }
        .tarjeta-alerta { background: #fff5f5; border-color: #feb2b2; color: #9b1c1c; }
        .tarjeta .numero { font-size: 24px; font-weight: bold; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { border: 1px solid #dce1e7; padding: 8px 9px; text-align: left; }
        th { background: #eef2f7; }
        .badge-tardia { display: inline-block; background: #fdecea; color: #9b1c1c; border: 1px solid #f5c2c7; padding: 2px 7px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .badge-ok { display: inline-block; background: #e8f5e9; color: #1e6b34; border: 1px solid #badbcc; padding: 2px 7px; border-radius: 4px; font-size: 12px; font-weight: bold; }

        @media print {
            body { margin: 0; background: #fff; }
            .contenedor { box-shadow: none; max-width: 100%; padding: 0; }
            .nav, .filtros, .no-print { display: none !important; }
        }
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

    <h2>Reporte de Préstamos de Equipo</h2>

    <form method="get" action="<?php echo site_url('reportes/prestamos'); ?>" class="filtros">
        <div class="campo">
            <label for="fecha_inicio">Fecha inicio</label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?php echo htmlspecialchars((string) $filtros['fecha_inicio'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="campo">
            <label for="fecha_fin">Fecha fin</label>
            <input type="date" id="fecha_fin" name="fecha_fin" value="<?php echo htmlspecialchars((string) $filtros['fecha_fin'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="campo">
            <label for="solicitante">Solicitante / No. control</label>
            <input type="text" id="solicitante" name="solicitante" value="<?php echo htmlspecialchars((string) $filtros['solicitante'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nombre o matrícula">
        </div>

        <div class="campo">
            <label for="estatus">Estatus del préstamo</label>
            <select id="estatus" name="estatus">
                <option value="">Todos</option>
                <option value="activo" <?php echo ($filtros['estatus'] === 'activo') ? 'selected' : ''; ?>>Activo</option>
                <option value="devuelto" <?php echo ($filtros['estatus'] === 'devuelto') ? 'selected' : ''; ?>>Devuelto</option>
                <option value="retrasado" <?php echo ($filtros['estatus'] === 'retrasado') ? 'selected' : ''; ?>>Retrasado</option>
            </select>
        </div>

        <div class="acciones-filtros">
            <button type="submit">Filtrar</button>
            <a href="<?php echo site_url('reportes/prestamos'); ?>" class="btn-secundario">Limpiar</a>
            <button type="button" class="btn-imprimir" onclick="window.print();">Imprimir</button>
        </div>
    </form>

    <div class="resumen">
        <div class="tarjeta">
            <div>Total de préstamos consultados</div>
            <div class="numero"><?php echo (int) $total_registros; ?></div>
        </div>
        <div class="tarjeta tarjeta-alerta">
            <div>Indicador de devoluciones tardías</div>
            <div class="numero"><?php echo (int) $devoluciones_tardias; ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Equipo</th>
                <th>Solicitante</th>
                <th>Fecha préstamo</th>
                <th>Estimada</th>
                <th>Devolución real</th>
                <th>Estatus</th>
                <th>Indicador tardía</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($prestamos)): ?>
                <?php foreach ($prestamos as $row): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($row['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                            <?php echo htmlspecialchars($row['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($row['nombre_solicitante'], ENT_QUOTES, 'UTF-8'); ?><br>
                            <small>No. control: <?php echo htmlspecialchars($row['no_control'], ENT_QUOTES, 'UTF-8'); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['fecha_prestamo'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['fecha_devolucion_estimada'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo !empty($row['fecha_devolucion_real']) ? htmlspecialchars($row['fecha_devolucion_real'], ENT_QUOTES, 'UTF-8') : 'Pendiente'; ?></td>
                        <td><?php echo htmlspecialchars($row['estatus_prestamo'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <?php if (!empty($row['devolucion_tardia'])): ?>
                                <span class="badge-tardia">Devolución tardía</span>
                            <?php else: ?>
                                <span class="badge-ok">A tiempo / Sin retraso</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No se encontraron préstamos con los filtros seleccionados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
>>>>>>> 5924f3fb00c73c61dd9853d33c605fa6159235fd
