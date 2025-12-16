<?php
require_once __DIR__ . '/../db.php';
session_start();
if (empty($_SESSION['is_admin'])) { header('Location: ../login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
if ($id<=0) { header('Location: index.php'); exit; }
$stmt = $conn->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
$stmt->bind_param('i',$id); $stmt->execute(); $res = $stmt->get_result();
if (!$p = $res->fetch_assoc()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $category = intval($_POST['category_id'] ?? 0);
    $imageName = $p['image'];
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time().rand(1000,9999).'.'. $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . "/../uploads/" . $imageName);
    }
    $upd = $conn->prepare('UPDATE products SET category_id=?, name=?, description=?, price=?, image=?, stock=? WHERE id=?');
    $upd->bind_param('isssiii', $category, $name, $desc, $price, $imageName, $stock, $id);
    if ($upd->execute()) { header('Location: index.php'); exit; } else { $error='Error al actualizar.'; }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Editar</title><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="wrap"><h2>Editar Producto</h2>
<?php if($error) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
<form method="post" enctype="multipart/form-data" class="form">
  <label>Nombre:<input name="name" value="<?php echo htmlspecialchars($p['name']); ?>" required></label>
  <label>Descripción:<textarea name="description"><?php echo htmlspecialchars($p['description']); ?></textarea></label>
  <label>Precio:<input name="price" type="number" step="0.01" value="<?php echo $p['price']; ?>" required></label>
  <label>Stock:<input name="stock" type="number" value="<?php echo $p['stock']; ?>" required></label>
  <label>Categoría (id):<input name="category_id" type="number" value="<?php echo $p['category_id']; ?>"></label>
  <label>Imagen actual: <?php if($p['image']) echo htmlspecialchars($p['image']); else echo 'Ninguna'; ?></label>
  <label>Nueva imagen:<input name="image" type="file" accept="image/*"></label>
  <button>Actualizar</button>
</form><p><a href="index.php">Volver</a></p></div></body></html>