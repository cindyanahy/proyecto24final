<?php
require_once __DIR__ . '/../../partials/header.php';
require_role(['Administrador','Empleado']);
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$row = null;
if ($id) {
    $st = $pdo->prepare("SELECT * FROM clientes WHERE id=?");
    $st->execute([$id]);
    $row = $st->fetch();
}
if (!$row) { echo '<div class="alert alert-warning">Registro no encontrado.</div>'; require_once __DIR__ . '/../../partials/footer.php'; exit; }
$error = $msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $st = $pdo->prepare("UPDATE clientes SET nombre = ?, correo = ?, contraseña = ?, teléfono = ? WHERE id=?");
        $st->execute([$_POST['nombre'], $_POST['correo'], $_POST['contraseña'], $_POST['teléfono'], $_GET['id']]);
        $msg = 'Registro actualizado.';
        // Refrescar datos
        $st = $pdo->prepare("SELECT * FROM clientes WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch();
    } catch (Throwable $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}
?>
<h1 class="mb-3">Editar - Cliente</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" novalidate>
<div class="mb-3">
  <label class="form-label">Nombre</label>
  <input type="text" name="nombre" value="<?= htmlspecialchars($row["nombre"]) ?>" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Correo</label>
  <input type="text" name="correo" value="<?= htmlspecialchars($row["correo"]) ?>" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Contraseña</label>
  <input type="text" name="contraseña" value="<?= htmlspecialchars($row["contraseña"]) ?>" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Teléfono</label>
  <input type="text" name="teléfono" value="<?= htmlspecialchars($row["teléfono"]) ?>" class="form-control" required>
</div>
  <button class="btn btn-primary">Actualizar</button>
  <a class="btn btn-secondary" href="/event-salon/admin/clientes/list.php">Volver</a>
</form>
<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
