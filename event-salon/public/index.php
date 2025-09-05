
<?php
// public/index.php
// Página pública: lista eventos disponibles para clientes
require_once __DIR__ . '/../partials/header.php';

$pdo = db();
$events = $pdo->query("SELECT * FROM eventos ORDER BY fecha, hora")->fetchAll();
?>
<h1 class="mb-3">Eventos disponibles</h1>
<div class="row g-3">
<?php foreach ($events as $e): ?>
  <div class="col-md-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($e['nombre']) ?></h5>
        <p class="card-text mb-1"><strong>Fecha:</strong> <?= htmlspecialchars($e['fecha']) ?></p>
        <p class="card-text mb-1"><strong>Hora:</strong> <?= htmlspecialchars($e['hora']) ?></p>
        <p class="card-text mb-1"><strong>Capacidad:</strong> <?= (int)$e['capacidad'] ?></p>
        <p class="card-text"><strong>Precio:</strong> $<?= number_format((float)$e['precio'], 2) ?></p>
        <a class="btn btn-outline-primary w-100" href="#">Consultar</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
<?php if (count($events) === 0): ?>
  <div class="col-12">
    <div class="alert alert-info">No hay eventos disponibles todavía.</div>
  </div>
<?php endif; ?>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
