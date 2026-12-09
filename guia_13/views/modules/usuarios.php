<?php require __DIR__ . '/../layouts/header.php'; ?>
<section class="panel">
    <h2>Listado de usuarios activos - Guía 13</h2>
    <?php if ($usuarios): ?>
    <table><thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Fecha</th></tr></thead><tbody>
    <?php foreach ($usuarios as $usuario): ?>
      <tr><td><?= e((string)$usuario['id']) ?></td><td><?= e($usuario['nombre']) ?></td><td><?= e($usuario['email']) ?></td><td><?= e($usuario['rol']) ?></td><td><?= e($usuario['fecha_registro']) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table>
    <?php else: ?><p>No hay usuarios activos.</p><?php endif; ?>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
