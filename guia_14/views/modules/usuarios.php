<?php require __DIR__ . '/../layouts/header.php'; ?>
<section class="panel">
    <h2>Listado de usuarios activos</h2>
    <?php if (isset($_GET['actualizado'])): ?><p class="notice">Usuario actualizado correctamente.</p><?php endif; ?>
    <?php if (isset($_GET['eliminado'])): ?><p class="notice">Usuario desactivado correctamente.</p><?php endif; ?>

    <?php if (count($usuarios) > 0): ?>
        <table>
            <thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Registro</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= e((string)$usuario['id']) ?></td>
                    <td><?= e($usuario['nombre']) ?></td>
                    <td><?= e($usuario['email']) ?></td>
                    <td><?= e($usuario['rol']) ?></td>
                    <td><?= e($usuario['fecha_registro']) ?></td>
                    <td>
                        <a class="btn" href="index.php?action=editar&id=<?= (int)$usuario['id'] ?>">Editar</a>
                        <form class="inline" method="POST" action="index.php?action=eliminar" onsubmit="return confirm('¿Deseas desactivar este usuario?');">
                            <input type="hidden" name="id" value="<?= (int)$usuario['id'] ?>">
                            <button class="danger" type="submit">Desactivar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay usuarios activos para mostrar.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
