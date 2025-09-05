<?php
require_once __DIR__ . '/../../partials/header.php';
require_role(['Administrador','Empleado']);
$error = $msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = db();
        $st = $pdo->prepare("INSERT INTO finanzas (fecha, ingresos, gastos, balance) VALUES (?, ?, ?, ?)");
        $st->execute([$_POST['fecha'], $_POST['ingresos'], $_POST['gastos'], $_POST['balance']]);
        $msg = 'Registro creado correctamente.';
    } catch (Throwable $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}
?>
<h1 class="mb-3">Nuevo - Finanza</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" novalidate>
<div class="mb-3">
  <label class="form-label">Fecha</label>
  <input type="date" name="fecha" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Ingresos</label>
  <input type="number" step="0.01" name="ingresos" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Gastos</label>
  <input type="number" step="0.01" name="gastos" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Balance</label>
  <input type="number" step="0.01" name="balance" class="form-control" required>
</div>
  <button class="btn btn-success">Guardar</button>
  <a class="btn btn-secondary" href="/event-salon/admin/finanzas/list.php">Volver</a>
</form>
<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
