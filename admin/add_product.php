<?php
require_once __DIR__ . '/../db.php';
session_start();
if (empty($_SESSION['is_admin'])) { header('Location: ../login.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $category = intval($_POST['category_id'] ?? 0);
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time().rand(1000,9999).'.'. $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . "/../uploads/" . $imageName);
    }
    $ins = $conn->prepare('INSERT INTO products (category_id,name,description,price,image,stock,created_at) VALUES (?,?,?,?,?,?,NOW())');
    $ins->bind_param('isssii', $category, $name, $desc, $price, $imageName, $stock);
    if ($ins->execute()) {
        header('Location: index.php'); exit;
    } else { $error = 'Error al guardar producto.'; }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Agregar</title><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="wrap"><h2>Agregar Producto</h2>
<?php if($error) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
<form method="post" enctype="multipart/form-data" class="form">
  <label>Nombre:<input name="name" required></label>
  <label>Descripción:<textarea name="description"></textarea></label>
  <label>Precio:<input name="price" type="number" step="0.01" required></label>
  <label>Stock:<input name="stock" type="number" required></label>
  <label>Categoría (id):<input name="category_id" type="number"></label>
  <label>Imagen:<input name="image" type="file" accept="image/*"></label>
  <button>Guardar</button>
</form><p><a href="index.php">Volver</a></p></div></body></html>