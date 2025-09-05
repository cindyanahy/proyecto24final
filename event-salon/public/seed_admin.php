
<?php
// public/seed_admin.php
// Crea/actualiza un usuario administrador por defecto.
require_once __DIR__ . '/../config/db.php';

$correo = 'admin@salon.com';
$pass = 'Admin123*';
$hash = password_hash($pass, PASSWORD_DEFAULT);

$pdo = db();
$pdo->beginTransaction();
// Asegurar rol
$role = $pdo->query("SELECT id FROM roles WHERE nombre='Administrador'")->fetch();
if (!$role) {
  $pdo->exec("INSERT INTO roles (nombre) VALUES ('Administrador')");
  $role_id = (int)$pdo->lastInsertId();
} else {
  $role_id = (int)$role['id'];
}
// Upsert admin
$st = $pdo->prepare("SELECT id FROM usuarios WHERE correo=?");
$st->execute([$correo]);
if ($st->fetch()) {
  $st2 = $pdo->prepare("UPDATE usuarios SET contraseña=?, role_id=? WHERE correo=?");
  $st2->execute([$hash, $role_id, $correo]);
} else {
  $st2 = $pdo->prepare("INSERT INTO usuarios (nombre, correo, contraseña, role_id) VALUES (?,?,?,?)");
  $st2->execute(['Administrador', $correo, $hash, $role_id]);
}
$pdo->commit();

echo "Admin creado/actualizado. Correo: $correo  Contraseña: $pass";
