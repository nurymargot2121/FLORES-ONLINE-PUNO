<?php
require 'db.php';
$name = 'Admin';
$email = 'admin@florapp.local';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$is_admin = 1;
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s',$email); $stmt->execute(); $stmt->store_result();
if ($stmt->num_rows == 0) {
    $ins = $conn->prepare('INSERT INTO users (name,email,password,is_admin,created_at) VALUES (?,?,?,?,NOW())');
    $ins->bind_param('sssi', $name, $email, $password, $is_admin);
    if ($ins->execute()) echo 'Admin creado: ' . $email . ' / pass: admin123';
    else echo 'Error al crear admin.';
} else { echo 'Admin ya existe.'; }
echo '<p>Por seguridad borra este archivo después de usarlo.</p>';