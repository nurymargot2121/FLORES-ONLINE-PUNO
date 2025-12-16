<?php
require 'header.php';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }
$stmt = $conn->prepare('SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ? LIMIT 1');
$stmt->bind_param('i',$id);
$stmt->execute();
$res = $stmt->get_result();
if (!$p = $res->fetch_assoc()) { echo '<p>Producto no encontrado.</p>'; require 'footer.php'; exit; }
?>
<article class="product-detail">
  <div class="left">
    <?php if($p['image']): ?><img src="uploads/<?php echo htmlspecialchars($p['image']); ?>" alt=""><?php else: ?><div class="thumb placeholder">Sin imagen</div><?php endif; ?>
  </div>
  <div class="right">
    <h2><?php echo htmlspecialchars($p['name']); ?></h2>
    <p class="muted">Categoría: <?php echo htmlspecialchars($p['category']); ?></p>
    <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
    <p class="price">S/. <?php echo number_format($p['price'],2); ?></p>
    <form action="add_to_cart.php" method="post">
      <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
      <label>Cantidad: <input type="number" name="qty" value="1" min="1"></label>
      <button>Añadir al carrito</button>
    </form>
  </div>
</article>
<?php require 'footer.php'; ?>