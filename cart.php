<?php
require 'header.php';
$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0.0;
if (!empty($cart)) {
    foreach($cart as $pid => $q) {
        $stmt = $conn->prepare('SELECT id,name,price,image FROM products WHERE id = ? LIMIT 1');
        $stmt->bind_param('i',$pid);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($p = $res->fetch_assoc()) {
            $p['qty'] = $q;
            $p['subtotal'] = $p['price'] * $q;
            $total += $p['subtotal'];
            $items[] = $p;
        }
    }
}
?>
<h2>Carrito</h2>
<?php if(empty($items)): ?>
  <p>Tu carrito está vacío.</p>
<?php else: ?>
<form action="update_cart.php" method="post">
<table class="carttable">
<tr><th>Producto</th><th>Precio</th><th>Cant.</th><th>Subtotal</th><th>Quitar</th></tr>
<?php foreach($items as $it): ?>
  <tr>
    <td><?php echo htmlspecialchars($it['name']); ?></td>
    <td>S/. <?php echo number_format($it['price'],2); ?></td>
    <td><input type="number" name="qty[<?php echo $it['id']; ?>]" value="<?php echo $it['qty']; ?>" min="1" style="width:70px;"></td>
    <td>S/. <?php echo number_format($it['subtotal'],2); ?></td>
    <td><a href="update_cart.php?remove=<?php echo $it['id']; ?>">Quitar</a></td>
  </tr>
<?php endforeach; ?>
<tr><td colspan="3"><strong>Total</strong></td><td><strong>S/. <?php echo number_format($total,2); ?></strong></td><td></td></tr>
</table>
<button>Actualizar carrito</button>
</form>
<form action="checkout.php" method="get"><button>Finalizar compra</button></form>
<?php endif; ?>
<?php require 'footer.php'; ?>