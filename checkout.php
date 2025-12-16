<?php
require 'header.php';
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header('Location: login.php'); exit;
}
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) { echo '<p>Carrito vacío.</p>'; require 'footer.php'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    $delivery_date = $_POST['delivery_date'] ?? null;
    if (!$address) { $error = 'Dirección requerida.'; }
    else {
        $conn->begin_transaction();
        try {
            $total = 0.0;
            $items = [];
            foreach($cart as $pid => $q) {
                $stmt = $conn->prepare('SELECT id,price FROM products WHERE id = ? LIMIT 1');
                $stmt->bind_param('i',$pid);
                $stmt->execute();
                $res = $stmt->get_result();
                if ($p = $res->fetch_assoc()) {
                    $items[] = ['id'=>$p['id'],'price'=>$p['price'],'qty'=>$q];
                    $total += $p['price'] * $q;
                } else { throw new Exception('Producto inexistente: ' . $pid); }
            }
            $code = 'F'.time().rand(100,999);
            $ins = $conn->prepare('INSERT INTO orders (user_id, code, total, address, delivery_date) VALUES (?, ?, ?, ?, ?)');
            $uid = $_SESSION['user_id'];
            $ins->bind_param('isdss', $uid, $code, $total, $address, $delivery_date);
            $ins->execute();
            $order_id = $ins->insert_id;
            $ins_item = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
            foreach($items as $it) {
                $ins_item->bind_param('iiid', $order_id, $it['id'], $it['qty'], $it['price']);
                $ins_item->execute();
            }
            $conn->commit();
            unset($_SESSION['cart']);
            echo '<h2>Orden creada</h2><p>Código: <strong>'.htmlspecialchars($code).'</strong></p><p>Total S/. '.number_format($total,2).'</p>';
            require 'footer.php';
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $error = 'Error al procesar la orden: ' . $e->getMessage();
        }
    }
}
?>
<h2>Checkout</h2>
<?php if(!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
<form method="post" class="form">
  <label>Dirección de entrega:<br><textarea name="address" required></textarea></label>
  <label>Fecha de entrega: <input type="date" name="delivery_date"></label>
  <button>Pagar y Crear orden</button>
</form>
<?php require 'footer.php'; ?>