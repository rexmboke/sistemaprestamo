<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold mb-0"><i class="bi bi-laptop text-tecnm me-2"></i>Gestión de Equipos</h2>
        <p class="text-muted small mb-0">Administra el inventario de cómputo y laboratorio</p>
    </div>
    <a href="<?php echo site_url('equipos/crear'); ?>" class="btn btn-tecnm">
        <i class="bi bi-plus-lg me-1"></i> Nuevo equipo
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-start border-4 border-secondary h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Total de equipos</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?php echo (int) $resumen['total']; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="text-success small fw-semibold">Disponibles</div>
                <div class="fs-3 fw-bold text-success mt-1"><?php echo (int) $resumen['disponible']; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="text-primary small fw-semibold">Prestados</div>
                <div class="fs-3 fw-bold text-primary mt-1"><?php echo (int) $resumen['prestado']; ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="text-warning-emphasis small fw-semibold">En mantenimiento</div>
                <div class="fs-3 fw-bold text-warning-emphasis mt-1"><?php echo (int) $resumen['mantenimiento']; ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?php echo site_url('equipos'); ?>" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label for="buscar" class="form-label small fw-semibold">Buscar equipo</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control" id="buscar" name="buscar"
                           value="<?php echo htmlspecialchars((string) $filtros['buscar'], ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="Código, nombre o categoría">
                </div>
            </div>

            <div class="col-12 col-md-4">
                <label for="estado" class="form-label small fw-semibold">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="disponible" <?php echo ($filtros['estado'] === 'disponible') ? 'selected' : ''; ?>>Disponible</option>
                    <option value="prestado" <?php echo ($filtros['estado'] === 'prestado') ? 'selected' : ''; ?>>Prestado</option>
                    <option value="mantenimiento" <?php echo ($filtros['estado'] === 'mantenimiento') ? 'selected' : ''; ?>>Mantenimiento</option>
                </select>
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-tecnm flex-fill">
                    <i class="bi bi-funnel me-1"></i> Filtrar
                </button>
                <a href="<?php echo site_url('equipos'); ?>" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Código</th>
                    <th>Nombre del equipo</th>
                    <th>Categoría</th>
                    <th>Estado</th>
                    <th class="text-end pe-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($equipos)): ?>
                    <?php foreach ($equipos as $eq): ?>
                        <?php
                            $clase_badge = 'text-bg-secondary';
                            if ($eq['estado'] === 'disponible') $clase_badge = 'text-bg-success';
                            elseif ($eq['estado'] === 'prestado') $clase_badge = 'text-bg-primary';
                            elseif ($eq['estado'] === 'mantenimiento') $clase_badge = 'text-bg-warning';
                        ?>
                        <tr>
                            <td class="ps-3 text-muted">#<?php echo (int) $eq['id_equipo']; ?></td>
                            <td><span class="fw-semibold"><?php echo htmlspecialchars($eq['codigo_inventario'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td><?php echo htmlspecialchars($eq['nombre_equipo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><span class="badge text-bg-light border text-dark"><?php echo htmlspecialchars($eq['categoria'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td><span class="badge <?php echo $clase_badge; ?> text-capitalize"><?php echo htmlspecialchars($eq['estado'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?php echo site_url('equipos/editar/' . (int) $eq['id_equipo']); ?>" class="btn btn-sm btn-outline-warning" title="Editar">
                                        <i class="bi bi-pencil-square me-1"></i>Editar
                                    </a>
                                    <?php echo form_open('equipos/eliminar/' . (int) $eq['id_equipo'], ['class' => 'd-inline', 'onsubmit' => "return confirm('¿Seguro que deseas eliminar el equipo " . htmlspecialchars($eq['codigo_inventario'], ENT_QUOTES, 'UTF-8') . "?');"]); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                            <i class="bi bi-trash me-1"></i>Eliminar
                                        </button>
                                    <?php echo form_close(); ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                            No se encontraron equipos registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
