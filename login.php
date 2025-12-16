<?php
require 'header.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id,name,password,is_admin FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($user = $res->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['is_admin'] = (int)$user['is_admin'];
            $redir = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);
            header('Location: ' . $redir); exit;
        } else { $error = 'Contraseña incorrecta.'; }
    } else { $error = 'Usuario no existe.'; }
}
?>
<h2>Ingresar</h2>
<?php if($error) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
<form method="post" class="form">
  <label>Email: <input type="email" name="email" required></label>
  <label>Contraseña: <input type="password" name="password" required></label>
  <button>Ingresar</button>
</form>
<?php require 'footer.php'; ?>