<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UniEventos - Gestión de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php?accion=listar">🎓 UniEventos</a>
        <?php if (isset($_SESSION["usuario"])): ?>
            <span class="d-flex align-items-center gap-3">
                <span class="text-light small">Hola, <?= htmlspecialchars($_SESSION["usuario"]["nombre"]) ?></span>
                <a href="index.php?accion=logout" class="btn btn-outline-light btn-sm"
                   onclick="return confirm('¿Seguro que deseas cerrar sesión?');">
                    Cerrar sesión
                </a>
            </span>
        <?php endif; ?>
    </div>
</nav>

<div class="container pb-5">

    <?php if (isset($_SESSION["mensaje"])): ?>
        <div class="alert alert-<?= htmlspecialchars($_SESSION["mensaje_tipo"] ?? "info") ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION["mensaje"]) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION["mensaje"], $_SESSION["mensaje_tipo"]); ?>
    <?php endif; ?>
