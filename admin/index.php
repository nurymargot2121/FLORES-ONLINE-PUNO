<?php
require_once __DIR__ . '/../db.php';
session_start();
if (empty($_SESSION['is_admin'])) { header('Location: ../login.php'); exit; }
$res = $conn->query('SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC');
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin - Productos</title><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="wrap"><h2>Admin - Productos</h2>
<p><a href="add_product.php">Agregar Producto</a> | <a href="../index.php">Ver sitio</a></p>
<table class="admintable">
<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr>
<?php while($p = $res->fetch_assoc()): ?>
<tr>
  <td><?php echo $p['id']; ?></td>
  <td><?php echo htmlspecialchars($p['name']); ?></td>
  <td>S/. <?php echo number_format($p['price'],2); ?></td>
  <td><?php echo $p['stock']; ?></td>
  <td><a href="edit_product.php?id=<?php echo $p['id']; ?>">Editar</a> | <a href="delete_product.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Eliminar?')">Eliminar</a></td>
</tr>
<?php endwhile; ?>
</table></div></body></html>