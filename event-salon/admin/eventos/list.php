<?php
require_once __DIR__ . '/../../partials/header.php';
require_role(['Administrador','Empleado']);
$pdo = db();
$rows = $pdo->query("SELECT id, nombre, fecha, hora, capacidad, precio FROM eventos ORDER BY id DESC")->fetchAll();
?>
<h1 class="mb-3">Eventos</h1>
<a href="/event-salon/admin/eventos/create.php" class="btn btn-primary mb-3">Nuevo</a>
<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead><tr><th>ID</th><th>Nombre</th><th>Fecha</th><th>Hora</th><th>Capacidad</th><th>Precio</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><?= htmlspecialchars($r['nombre']) ?></td><td><?= htmlspecialchars($r['fecha']) ?></td><td><?= htmlspecialchars($r['hora']) ?></td><td><?= htmlspecialchars($r['capacidad']) ?></td><td><?= htmlspecialchars($r['precio']) ?></td>
      <td class="text-nowrap">
        <a class="btn btn-sm btn-outline-secondary" href="/event-salon/admin/eventos/edit.php?id=<?= (int)$r['id'] ?>">Editar</a>
        <a class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar registro?" href="/event-salon/admin/eventos/delete.php?id=<?= (int)$r['id'] ?>">Eliminar</a>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (count($rows)===0): ?>
    <tr><td colspan="7" class="text-center text-muted">Sin registros</td></tr>
  <?php endif; ?>
  </tbody>
</table>
</div>
<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
