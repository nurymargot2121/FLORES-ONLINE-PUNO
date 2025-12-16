<?php
// db.php - conexión simple mysqli (sin .env)
// Ajusta estos valores si usas otro usuario/contraseña
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'florapp';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die('Error de conexión a BD: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
?>