<?php require __DIR__ . "/../layout/header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5 class="card-title mb-3 text-center">Iniciar sesión</h5>

                <?php if (isset($_SESSION["error_login"])): ?>
                    <div class="alert alert-danger">
                        ❌ <?= htmlspecialchars($_SESSION["error_login"]) ?>
                    </div>
                    <?php unset($_SESSION["error_login"]); ?>
                <?php endif; ?>

                <form action="index.php?accion=validarLogin" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Correo institucional</label>
                        <input type="email" class="form-control" name="correo"
                               placeholder="usuario@ug.edu.ec" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" class="form-control" name="password"
                               placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>
                </form>

                <p class="text-muted small mt-3 mb-0 text-center">
                    Estudiante: estudiante@ug.edu.ec / estudiante123<br>
                    Admin: admin@ug.edu.ec / admin123
                </p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . "/../layout/footer.php"; ?>
