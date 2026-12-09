<?php require __DIR__ . '/../layouts/header.php'; ?>
<section class="panel">
    <h2>Editar usuario</h2>
    <form method="POST" action="index.php?action=actualizar">
        <input type="hidden" name="id" value="<?= (int)$usuario['id'] ?>">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" maxlength="100" required value="<?= e($usuario['nombre']) ?>">
        <label for="email">Correo electrónico</label>
        <input id="email" name="email" type="email" maxlength="150" required value="<?= e($usuario['email']) ?>">
        <label for="rol">Rol</label>
        <select id="rol" name="rol">
            <option value="usuario" <?= $usuario['rol'] === 'usuario' ? 'selected' : '' ?>>Usuario</option>
            <option value="admin" <?= $usuario['rol'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
        </select>
        <button type="submit">Guardar cambios</button>
        <a class="btn" href="index.php?action=listar">Cancelar</a>
    </form>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
