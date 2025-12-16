<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>FlorApp</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <h1 class="brand"><a href="index.php">FlorApp</a></h1>
    <nav class="main-nav">
      <a href="index.php">Catálogo</a>
      <a href="cart.php">Carrito (<?php echo isset($_SESSION['cart'])? array_sum($_SESSION['cart']) : 0; ?>)</a>
      <?php if(isset($_SESSION['user_id'])): ?>
        <span class="welcome">Hola <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        <a href="logout.php">Salir</a>
        <?php if(!empty($_SESSION['is_admin'])): ?> <a href="admin/index.php">Admin</a><?php endif; ?>
      <?php else: ?>
        <a href="register.php">Registro</a>
        <a href="login.php">Ingresar</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="wrap">