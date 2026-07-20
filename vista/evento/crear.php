<?php require __DIR__ . "/../layout/header.php"; ?>

<a href="index.php?accion=listar" class="btn btn-link ps-0">&larr; Volver al listado</a>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <h5 class="card-title mb-3">Crear nuevo evento</h5>
        <?php
        $accionForm = "guardarCrear";
        $esEdicion = false;
        require __DIR__ . "/_form.php";
        ?>
    </div>
</div>

<?php require __DIR__ . "/../layout/footer.php"; ?>
