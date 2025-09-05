<?php
require_once __DIR__ . '/../../partials/header.php';
require_role(['Administrador','Empleado']);
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo = db();
    $st = $pdo->prepare("DELETE FROM proveedores WHERE id=?");
    $st->execute([$id]);
}
header('Location: /event-salon/admin/proveedores/list.php');
exit;
