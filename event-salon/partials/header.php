
<?php
// partials/header.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Salón de Eventos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/event-salon/public/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/event-salon/public/">Salón de Eventos</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/event-salon/public/">Inicio</a></li>
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="/event-salon/admin/dashboard.php">Panel</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if (!$user): ?>
          <li class="nav-item"><a class="nav-link" href="/event-salon/public/login.php">Ingresar</a></li>
          <li class="nav-item"><a class="nav-link" href="/event-salon/public/register.php">Registrarse</a></li>
        <?php else: ?>
          <li class="nav-item"><span class="navbar-text me-2">Hola, <?= htmlspecialchars($user['nombre']) ?></span></li>
          <li class="nav-item"><a class="nav-link" href="/event-salon/public/logout.php">Salir</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
