<?php require __DIR__ . "/../layout/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Todos los eventos</h4>
    <a href="index.php?accion=crear" class="btn btn-danger">+ Nuevo evento</a>
</div>

<!-- Alerta para las respuestas AJAX (ver/editar sin recargar) -->
<div id="alertaAjax" class="alert" style="display:none"></div>

<table class="table table-striped table-bordered bg-white align-middle">
    <thead class="table-dark">
        <tr>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Fecha</th>
            <th>Lugar</th>
            <th>Inscritos</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($eventos)): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">No hay eventos registrados todavía.</td></tr>
        <?php else: ?>
            <?php foreach ($eventos as $ev): ?>
            <tr data-id="<?= (int) $ev["id"] ?>">
                <td class="col-nombre"><?= htmlspecialchars($ev["nombre"]) ?></td>
                <td class="col-categoria"><?= htmlspecialchars(ucfirst($ev["categoria"])) ?></td>
                <td><?= htmlspecialchars(date("d/m/Y", strtotime($ev["fecha"]))) ?></td>
                <td class="col-lugar"><?= htmlspecialchars($ev["lugar"]) ?></td>
                <td><?= (int) $ev["inscritos"] ?> / <?= (int) $ev["cupo"] ?></td>
                <td class="col-estado">
                    <span class="badge bg-<?= $ev["estado"] === "activo" ? "success" : ($ev["estado"] === "pendiente" ? "warning text-dark" : ($ev["estado"] === "finalizado" ? "secondary" : "danger")) ?>">
                        <?= htmlspecialchars(ucfirst($ev["estado"])) ?>
                    </span>
                </td>
                <td>
                    <button type="button" class="btn btn-secondary btn-sm btn-ver-ajax" data-id="<?= (int) $ev["id"] ?>">
                        Ver
                    </button>
                    <button type="button" class="btn btn-warning btn-sm btn-editar-ajax" data-id="<?= (int) $ev["id"] ?>">
                        Editar
                    </button>
                    <a href="index.php?accion=eliminar&id=<?= (int) $ev["id"] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Seguro que deseas eliminar este evento? Esta acción no se puede deshacer.');">
                        Eliminar
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<!-- Modal: CONSULTAR evento (AJAX, sin recargar la página) -->
<div class="modal fade" id="modalVerEvento" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle del evento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="cuerpoVerEvento">
                <p class="text-muted">Cargando...</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal: EDITAR evento (AJAX, sin recargar la página) -->
<div class="modal fade" id="modalEditarEvento" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar evento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formEditarEvento">
                    <input type="hidden" name="id">
                    <div class="mb-2">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="nombre" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" name="descripcion" rows="2"></textarea>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Categoría</label>
                            <select class="form-select" name="categoria">
                                <option value="academico">Académico</option>
                                <option value="cultural">Cultural</option>
                                <option value="deportivo">Deportivo</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Estado</label>
                            <select class="form-select" name="estado">
                                <option value="activo">Activo</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="finalizado">Finalizado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <label class="form-label">Fecha</label>
                            <input type="date" class="form-control" name="fecha" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Hora inicio</label>
                            <input type="time" class="form-control" name="hora_inicio" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Hora fin</label>
                            <input type="time" class="form-control" name="hora_fin">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-8">
                            <label class="form-label">Lugar</label>
                            <input type="text" class="form-control" name="lugar" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label">Cupo</label>
                            <input type="number" min="1" class="form-control" name="cupo" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Guardar cambios</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="public/js/eventos.js"></script>

<?php require __DIR__ . "/../layout/footer.php"; ?>
