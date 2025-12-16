<?php
require 'header.php';

// Obtener productos (con columna created_at existe en SQL)
$res = $conn->query("SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
?>
<h2>Catálogo</h2>
<div class="grid">
<?php while($p = $res->fetch_assoc()): ?>
  <div class="card">
    <?php if(!empty($p['image'])): ?>
      <img src="uploads/<?php echo htmlspecialchars($p['image']); ?>" alt="" class="thumb">
    <?php else: ?>
      <div class="thumb placeholder">Sin imagen</div>
    <?php endif; ?>
    <h3><?php echo htmlspecialchars($p['name']); ?></h3>
    <small class="muted"><?php echo htmlspecialchars($p['category']); ?></small>
    <p><?php echo nl2br(htmlspecialchars(substr($p['description'],0,140))); ?><?php if(strlen($p['description'])>140) echo '...'; ?></p>
    <div class="price">S/. <?php echo number_format($p['price'],2); ?></div>
    <form action="add_to_cart.php" method="post" class="smallform">
      <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
      <input type="number" name="qty" value="1" min="1" class="qty">
      <button>Añadir</button>
      <a class="details" href="product.php?id=<?php echo $p['id']; ?>">Ver</a>
    </form>
  </div>
<?php endwhile; ?>
</div>
<?php require 'footer.php'; ?>