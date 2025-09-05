<?php
require_once __DIR__ . '/../../partials/header.php';
require_role(['Administrador','Empleado']);
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$row = null;
if ($id) {
    $st = $pdo->prepare("SELECT * FROM finanzas WHERE id=?");
    $st->execute([$id]);
    $row = $st->fetch();
}
if (!$row) { echo '<div class="alert alert-warning">Registro no encontrado.</div>'; require_once __DIR__ . '/../../partials/footer.php'; exit; }
$error = $msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $st = $pdo->prepare("UPDATE finanzas SET fecha = ?, ingresos = ?, gastos = ?, balance = ? WHERE id=?");
        $st->execute([$_POST['fecha'], $_POST['ingresos'], $_POST['gastos'], $_POST['balance'], $_GET['id']]);
        $msg = 'Registro actualizado.';
        // Refrescar datos
        $st = $pdo->prepare("SELECT * FROM finanzas WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch();
    } catch (Throwable $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}
?>
<h1 class="mb-3">Editar - Finanza</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" novalidate>
<div class="mb-3">
  <label class="form-label">Fecha</label>
  <input type="date" name="fecha" value="<?= htmlspecialchars($row["fecha"]) ?>" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Ingresos</label>
  <input type="number" step="0.01" name="ingresos" value="<?= htmlspecialchars($row["ingresos"]) ?>" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Gastos</label>
  <input type="number" step="0.01" name="gastos" value="<?= htmlspecialchars($row["gastos"]) ?>" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Balance</label>
  <input type="number" step="0.01" name="balance" value="<?= htmlspecialchars($row["balance"]) ?>" class="form-control" required>
</div>
  <button class="btn btn-primary">Actualizar</button>
  <a class="btn btn-secondary" href="/event-salon/admin/finanzas/list.php">Volver</a>
</form>
<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
