<?php
$conexion = new mysqli('localhost', 'root', '', 'salon_eventos');
if ($conexion->connect_error) die('Error de conexión');
?>