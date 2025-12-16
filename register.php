<?php
require 'header.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$name) $errors[] = 'Nombre requerido.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';
    if (strlen($password) < 6) $errors[] = 'Contraseña >= 6 caracteres.';
    if ($password !== $password2) $errors[] = 'Contraseñas no coinciden.';

    if (empty($errors)) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s',$email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email ya registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
            $ins->bind_param('sss',$name,$email,$hash);
            if ($ins->execute()) {
                $_SESSION['user_id'] = $ins->insert_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['is_admin'] = 0;
                header('Location: index.php'); exit;
            } else {
                $errors[] = 'Error creando usuario.';
            }
        }
    }
}
?>
<h2>Registro</h2>
<?php foreach($errors as $e) echo '<p class="error>'.'' . htmlspecialchars($e) . "</p>"; ?>
<form method="post" class="form">
  <label>Nombre: <input name="name" required></label>
  <label>Email: <input type="email" name="email" required></label>
  <label>Contraseña: <input type="password" name="password" required></label>
  <label>Confirmar: <input type="password" name="password2" required></label>
  <button>Registrarme</button>
</form>
<?php require 'footer.php'; ?>