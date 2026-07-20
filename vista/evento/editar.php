<?php require __DIR__ . "/../layout/header.php"; ?>

<a href="index.php?accion=detalle&id=<?= (int) $evento["id"] ?>" class="btn btn-link ps-0">&larr; Volver al detalle</a>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <h5 class="card-title mb-3">Editar evento: <?= htmlspecialchars($evento["nombre"]) ?></h5>
        <?php
        $accionForm = "guardarEditar";
        $esEdicion = true;
        require __DIR__ . "/_form.php";
        ?>
    </div>
</div>

<?php require __DIR__ . "/../layout/footer.php"; ?>
