<?php
require_once __DIR__ . '/../../partials/header.php';
require_role(['Administrador','Empleado']);
$pdo = db();
$rows = $pdo->query("SELECT id, nombre, correo, contraseña, teléfono FROM clientes ORDER BY id DESC")->fetchAll();
?>
<h1 class="mb-3">Clientes</h1>
<a href="/event-salon/admin/clientes/create.php" class="btn btn-primary mb-3">Nuevo</a>
<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Contraseña</th><th>Teléfono</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><?= htmlspecialchars($r['nombre']) ?></td><td><?= htmlspecialchars($r['correo']) ?></td><td><?= htmlspecialchars($r['contraseña']) ?></td><td><?= htmlspecialchars($r['teléfono']) ?></td>
      <td class="text-nowrap">
        <a class="btn btn-sm btn-outline-secondary" href="/event-salon/admin/clientes/edit.php?id=<?= (int)$r['id'] ?>">Editar</a>
        <a class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar registro?" href="/event-salon/admin/clientes/delete.php?id=<?= (int)$r['id'] ?>">Eliminar</a>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (count($rows)===0): ?>
    <tr><td colspan="6" class="text-center text-muted">Sin registros</td></tr>
  <?php endif; ?>
  </tbody>
</table>
</div>
<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
