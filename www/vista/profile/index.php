<section class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <h1 class="h3 mb-3">Mi perfil</h1>

        <form action="#" method="post" class="p-4 border rounded shadow-sm">
            <fieldset>
                <legend class="h5 mb-3">Datos de acceso</legend>

                <?php if (!empty($errores)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($errores) ?></div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="username" class="form-label">Nombre de usuario</label>
                    <input value="<?= $_SESSION["user"]["name"] ?? "" ?>" type="text" class="form-control" id="username" name="name" autocomplete="username" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input value="<?= $_SESSION["user"]["password"] ?? "" ?>" type="password" class="form-control" id="password" name="password" autocomplete="new-password" required>
                </div>
                <?php if (!isset($_SESSION["user"])): ?>
                    <input type="hidden" name="register" value="1">
                <?php else: ?>
                    <input type="hidden" name="update" value="1">
                <?php endif ?>

                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </fieldset>
        </form>
    </div>
</section>