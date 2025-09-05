
<?php
// public/register.php
// Registro de Cliente (crea en 'clientes' y 'usuarios' con rol Cliente)
require_once __DIR__ . '/../partials/header.php';

$msg = $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nombre && $correo && $telefono && $password) {
        try {
            $pdo = db();
            $pdo->beginTransaction();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $st = $pdo->prepare('INSERT INTO clientes (nombre, correo, contraseña, teléfono) VALUES (?,?,?,?)');
            $st->execute([$nombre, $correo, $hash, $telefono]);
            $cliente_id = (int)$pdo->lastInsertId();

            $st2 = $pdo->prepare('INSERT INTO usuarios (nombre, correo, contraseña, role_id, cliente_id) VALUES (?,?,?,?,?)');
            $st2->execute([$nombre, $correo, $hash, 3, $cliente_id]);
            $pdo->commit();
            $msg = 'Registro exitoso. Ahora puede iniciar sesión.';
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Error al registrar: ' . $e->getMessage();
        }
    } else {
        $error = 'Complete todos los campos.';
    }
}
?>
<div class="row justify-content-center">
  <div class="col-md-7">
    <h1 class="mb-3">Registro de cliente</h1>
    <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" novalidate>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nombre</label>
          <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Correo</label>
          <input type="email" name="correo" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Teléfono</label>
          <input type="text" name="telefono" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control" required>
        </div>
      </div>
      <div class="mt-3">
        <button class="btn btn-success">Crear cuenta</button>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
