<?php
require_once __DIR__ . '/../../partials/header.php';
require_role(['Administrador','Empleado']);
$error = $msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = db();
        $st = $pdo->prepare("INSERT INTO eventos (nombre, fecha, hora, capacidad, precio) VALUES (?, ?, ?, ?, ?)");
        $st->execute([$_POST['nombre'], $_POST['fecha'], $_POST['hora'], $_POST['capacidad'], $_POST['precio']]);
        $msg = 'Registro creado correctamente.';
    } catch (Throwable $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}
?>
<h1 class="mb-3">Nuevo - Evento</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" novalidate>
<div class="mb-3">
  <label class="form-label">Nombre</label>
  <input type="text" name="nombre" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Fecha</label>
  <input type="date" name="fecha" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Hora</label>
  <input type="time" name="hora" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Capacidad</label>
  <input type="number" step="1" name="capacidad" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Precio</label>
  <input type="number" step="0.01" name="precio" class="form-control" required>
</div>
  <button class="btn btn-success">Guardar</button>
  <a class="btn btn-secondary" href="/event-salon/admin/eventos/list.php">Volver</a>
</form>
<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
