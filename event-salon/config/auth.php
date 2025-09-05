
<?php
// config/auth.php
// Manejo de sesiones, login y helpers de autorización

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_name('salon_session');
    session_start();
}

function login(string $correo, string $password): bool {
    $pdo = db();
    $st = $pdo->prepare('SELECT * FROM usuarios WHERE correo = ?');
    $st->execute([$correo]);
    $u = $st->fetch();
    if (!$u) return false;
    if (!password_verify($password, $u['contraseña'])) return false;
    // Regenerate session ID to prevent fixation
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$u['id'],
        'nombre' => $u['nombre'],
        'correo' => $u['correo'],
        'role_id' => (int)$u['role_id'],
    ];
    return true;
}

function logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!current_user()) {
        header('Location: /event-salon/public/login.php');
        exit;
    }
}

function require_role(array $allowed): void {
    require_login();
    $role_id = (int)($_SESSION['user']['role_id'] ?? 0);
    // 1=Admin, 2=Empleado, 3=Cliente
    $roles = [
        'Administrador' => 1,
        'Empleado' => 2,
        'Cliente' => 3,
    ];
    $allowed_ids = array_map(fn($r) => $roles[$r], $allowed);
    if (!in_array($role_id, $allowed_ids, true)) {
        http_response_code(403);
        echo "<h1>403 Prohibido</h1><p>No tiene permisos para acceder a esta sección.</p>";
        exit;
    }
}
