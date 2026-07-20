<?php
// Variables esperadas al incluir este parcial:
// $accionForm  -> URL de destino del form (guardarCrear | guardarEditar)
// $evento      -> arreglo con los datos (vacío en modo creación)
// $esEdicion   -> bool

$evento = $evento ?? [];
$g = function ($campo, $default = "") use ($evento) {
    return htmlspecialchars($evento[$campo] ?? $default);
};
?>

<form action="index.php?accion=<?= $accionForm ?>" method="POST">

    <?php if (!empty($esEdicion)): ?>
        <input type="hidden" name="id" value="<?= (int) $evento["id"] ?>">
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Nombre del evento *</label>
            <input type="text" class="form-control" name="nombre" value="<?= $g("nombre") ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Categoría *</label>
            <select class="form-select" name="categoria" required>
                <?php foreach (["academico" => "Académico", "cultural" => "Cultural", "deportivo" => "Deportivo"] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= ($evento["categoria"] ?? "") === $val ? "selected" : "" ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" name="descripcion" rows="3"><?= $g("descripcion") ?></textarea>
        </div>

        <div class="col-md-4">
            <label class="form-label">Estado *</label>
            <select class="form-select" name="estado" required>
                <?php foreach (["activo" => "Activo", "pendiente" => "Pendiente", "finalizado" => "Finalizado", "cancelado" => "Cancelado"] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= ($evento["estado"] ?? "activo") === $val ? "selected" : "" ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Fecha *</label>
            <input type="date" class="form-control" name="fecha" value="<?= $g("fecha") ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Hora inicio *</label>
            <input type="time" class="form-control" name="hora_inicio" value="<?= substr($evento["hora_inicio"] ?? "", 0, 5) ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Hora fin</label>
            <input type="time" class="form-control" name="hora_fin" value="<?= substr($evento["hora_fin"] ?? "", 0, 5) ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Lugar *</label>
            <input type="text" class="form-control" name="lugar" value="<?= $g("lugar") ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Dirección</label>
            <input type="text" class="form-control" name="direccion" value="<?= $g("direccion") ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">Cupo *</label>
            <input type="number" min="1" class="form-control" name="cupo" value="<?= $g("cupo", 0) ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Costo</label>
            <input type="text" class="form-control" name="costo" value="<?= $g("costo", "Gratuito") ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Organizador</label>
            <input type="text" class="form-control" name="organizador" value="<?= $g("organizador") ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input type="text" class="form-control" name="telefono" value="<?= $g("telefono") ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Correo de contacto</label>
            <input type="email" class="form-control" name="email_contacto" value="<?= $g("email_contacto") ?>">
        </div>

        <div class="col-12">
            <label class="form-label">Requisitos</label>
            <textarea class="form-control" name="requisitos" rows="2"><?= $g("requisitos") ?></textarea>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            <?= !empty($esEdicion) ? "Guardar cambios" : "Crear evento" ?>
        </button>
        <a href="index.php?accion=listar" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
