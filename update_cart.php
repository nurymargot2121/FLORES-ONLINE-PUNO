<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qtys = $_POST['qty'] ?? [];
    foreach($qtys as $pid => $q) {
        $pid = intval($pid); $q = max(1,intval($q));
        if ($q <= 0) { unset($_SESSION['cart'][$pid]); } else { $_SESSION['cart'][$pid] = $q; }
    }
    header('Location: cart.php'); exit;
}
if (isset($_GET['remove'])) {
    $r = intval($_GET['remove']);
    unset($_SESSION['cart'][$r]);
    header('Location: cart.php'); exit;
}
header('Location: cart.php');