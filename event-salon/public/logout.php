
<?php
// public/logout.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
logout();
header('Location: /event-salon/public/');
exit;
