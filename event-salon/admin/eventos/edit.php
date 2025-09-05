<?php
require_once __DIR__ . '/../../partials/header.php';
require_role(['Administrador','Empleado']);
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$row = null;
if ($id) {
    $st = $pdo->prepare("SELECT * FROM eventos WHERE id=?");
    $st->execute([$id]);
    $row = $st->fetch();
}
if (!$row) { echo '<div class="alert alert-warning">Registro no encontrado.</div>'; require_once __DIR__ . '/../../partials/footer.php'; exit; }
$error = $msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $st = $pdo->prepare("UPDATE eventos SET nombre = ?, fecha = ?, hora = ?, capacidad = ?, precio = ? WHERE id=?");
        $st->execute([$_POST['nombre'], $_POST['fecha'], $_POST['hora'], $_POST['capacidad'], $_POST['precio'], $_GET['id']]);
        $msg = 'Registro actualizado.';
        // Refrescar datos
        $st = $pdo->prepare("SELECT * FROM eventos WHERE id=?");
        $st->execute([$id]);
        $row = $st->fetch();
    } catch (Throwable $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}
?>
<h1 class="mb-3">Editar - Evento</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" novalidate>
<div class="mb-3">
  <label class="form-label">Nombre</label>
  <input type="text" name="nombre" value="<?= htmlspecialchars($row["nombre"]) ?>" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Fecha</label>
  <input type="date" name="fecha" value="<?= htmlspecialchars($row["fecha"]) ?>" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Hora</label>
  <input type="time" name="hora" value="<?= htmlspecialchars($row["hora"]) ?>" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Capacidad</label>
  <input type="number" step="1" name="capacidad" value="<?= htmlspecialchars($row["capacidad"]) ?>" class="form-control" required>
</div>
<div class="mb-3">
  <label class="form-label">Precio</label>
  <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($row["precio"]) ?>" class="form-control" required>
</div>
  <button class="btn btn-primary">Actualizar</button>
  <a class="btn btn-secondary" href="/event-salon/admin/eventos/list.php">Volver</a>
</form>
<?php require_once __DIR__ . '/../../partials/footer.php'; ?>
