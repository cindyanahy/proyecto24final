<?php
require_once __DIR__ . '/../../partials/header.php';
require_role(['Administrador','Empleado']);
$pdo = db();
$rows = $pdo->query("SELECT id, fecha, ingresos, gastos, balance FROM finanzas ORDER BY id DESC")->fetchAll();
?>
<h1 class="mb-3">Finanzas</h1>
<a href="/event-salon/admin/finanzas/create.php" class="btn btn-primary mb-3">Nuevo</a>
<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead><tr><th>ID</th><th>Fecha</th><th>Ingresos</th><th>Gastos</th><th>Balance</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><?= htmlspecialchars($r['fecha']) ?></td><td><?= htmlspecialchars($r['ingresos']) ?></td><td><?= htmlspecialchars($r['gastos']) ?></td><td><?= htmlspecialchars($r['balance']) ?></td>
      <td class="text-nowrap">
        <a class="btn btn-sm btn-outline-secondary" href="/event-salon/admin/finanzas/edit.php?id=<?= (int)$r['id'] ?>">Editar</a>
        <a class="btn btn-sm btn-outline-danger" data-confirm="¿Eliminar registro?" href="/event-salon/admin/finanzas/delete.php?id=<?= (int)$r['id'] ?>">Eliminar</a>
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
