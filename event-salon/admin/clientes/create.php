<?php
require_once __DIR__ . '/../../partials/header.php';
require_role(['Administrador','Empleado']);
$error = $msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = db();
        $st = $pdo->prepare("INSERT INTO clientes (nombre, correo, contraseña, teléfono) VALUES (?, ?, ?, ?)");
        $st->execute([$_POST['nombre'], $_POST['correo'], $_POST['contraseña'], $_POST['teléfono']]);
        $msg = 'Registro creado correctamente.';
    } catch (Throwable $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}
?>
<h1 class="mb-3">Nuevo - Cliente</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" novalidate>
<div class="mb-3">
  <label class="form-label">Nombre</label>
  <input type="text" name="nombre" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Correo</label>
  <input type="text" name="correo" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Contraseña</label>
  <input type="text" name="contraseña" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Teléfono</label>
  <input type="text" name="teléfono" class="form-control" required>
</div>
  <button class="btn btn-success">Guardar</button>
  <a class="btn btn-secondary" href="/event-salon/admin/clientes/list.php">Volver</a>
</form>
<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
