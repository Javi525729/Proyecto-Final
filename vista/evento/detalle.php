<?php require __DIR__ . "/../layout/header.php"; ?>

<a href="index.php?accion=listar" class="btn btn-link ps-0">&larr; Volver al listado</a>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <span class="badge bg-info text-dark mb-2"><?= htmlspecialchars(ucfirst($evento["categoria"])) ?></span>
                <h3><?= htmlspecialchars($evento["nombre"]) ?></h3>
            </div>
            <span class="badge bg-<?= $evento["estado"] === "activo" ? "success" : ($evento["estado"] === "pendiente" ? "warning text-dark" : ($evento["estado"] === "finalizado" ? "secondary" : "danger")) ?> fs-6">
                <?= htmlspecialchars(ucfirst($evento["estado"])) ?>
            </span>
        </div>

        <p class="text-muted mt-2"><?= nl2br(htmlspecialchars($evento["descripcion"])) ?></p>

        <hr>

        <div class="row g-3">
            <div class="col-md-6">
                <strong>📅 Fecha:</strong> <?= htmlspecialchars(date("d/m/Y", strtotime($evento["fecha"]))) ?><br>
                <strong>🕐 Horario:</strong> <?= htmlspecialchars(substr($evento["hora_inicio"], 0, 5)) ?><?= $evento["hora_fin"] ? " — " . htmlspecialchars(substr($evento["hora_fin"], 0, 5)) : "" ?><br>
                <strong>📍 Lugar:</strong> <?= htmlspecialchars($evento["lugar"]) ?><br>
                <strong>🏠 Dirección:</strong> <?= htmlspecialchars($evento["direccion"] ?: "—") ?>
            </div>
            <div class="col-md-6">
                <strong>👥 Inscritos:</strong> <?= (int) $evento["inscritos"] ?> / <?= (int) $evento["cupo"] ?><br>
                <strong>💲 Costo:</strong> <?= htmlspecialchars($evento["costo"] ?: "Gratuito") ?><br>
                <strong>🏢 Organizador:</strong> <?= htmlspecialchars($evento["organizador"] ?: "—") ?><br>
                <strong>✉️ Contacto:</strong> <?= htmlspecialchars($evento["email_contacto"] ?: "—") ?>
                (<?= htmlspecialchars($evento["telefono"] ?: "—") ?>)
            </div>
        </div>

        <?php if (!empty($evento["requisitos"])): ?>
            <hr>
            <strong>Requisitos:</strong>
            <p class="mb-0"><?= nl2br(htmlspecialchars($evento["requisitos"])) ?></p>
        <?php endif; ?>

        <div class="mt-4 d-flex gap-2">
            <a href="index.php?accion=editar&id=<?= (int) $evento["id"] ?>" class="btn btn-warning">✏️ Editar</a>
            <a href="index.php?accion=eliminar&id=<?= (int) $evento["id"] ?>" class="btn btn-danger"
               onclick="return confirm('¿Seguro que deseas eliminar este evento? Esta acción no se puede deshacer.');">
                🗑 Eliminar
            </a>
        </div>
    </div>
</div>

<?php require __DIR__ . "/../layout/footer.php"; ?>
