
<?php
// admin/dashboard.php
require_once __DIR__ . '/../partials/header.php';
require_role(['Administrador','Empleado','Cliente']);

$u = current_user();
?>
<div class="row g-3">
  <div class="col-12">
    <h1 class="mb-1">Panel</h1>
    <p class="text-muted">Sesión: <strong><?= htmlspecialchars($u['correo']) ?></strong> — Rol ID: <?= (int)$u['role_id'] ?></p>
  </div>

  <?php if ($u['role_id'] <= 2): // Admin y Empleado ?>
  <div class="col-md-3">
    <a class="text-decoration-none" href="/event-salon/admin/eventos/list.php">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Eventos</h5>
          <p class="card-text">Gestionar eventos</p>
        </div>
      </div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="text-decoration-none" href="/event-salon/admin/clientes/list.php">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Clientes</h5>
          <p class="card-text">Gestionar clientes</p>
        </div>
      </div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="text-decoration-none" href="/event-salon/admin/proveedores/list.php">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Proveedores</h5>
          <p class="card-text">Gestionar proveedores</p>
        </div>
      </div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="text-decoration-none" href="/event-salon/admin/finanzas/list.php">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Finanzas</h5>
          <p class="card-text">Ingresos, gastos y balance</p>
        </div>
      </div>
    </a>
  </div>
  <?php else: ?>
  <div class="col-12">
    <div class="alert alert-info">Como cliente puede consultar los eventos disponibles en el menú.</div>
  </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
