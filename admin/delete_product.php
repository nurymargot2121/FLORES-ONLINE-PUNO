<?php
require_once __DIR__ . '/../db.php';
session_start();
if (empty($_SESSION['is_admin'])) { header('Location: ../login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
if ($id>0) {
    // opcional: eliminar imagen archivo
    $stmt = $conn->prepare('SELECT image FROM products WHERE id=? LIMIT 1'); $stmt->bind_param('i',$id); $stmt->execute(); $r=$stmt->get_result();
    if ($row=$r->fetch_assoc()) {
        if (!empty($row['image']) && file_exists(__DIR__ . '/../uploads/' . $row['image'])) {
            @unlink(__DIR__ . '/../uploads/' . $row['image']);
        }
    }
    $del = $conn->prepare('DELETE FROM products WHERE id = ?'); $del->bind_param('i',$id); $del->execute();
}
header('Location: index.php'); exit;