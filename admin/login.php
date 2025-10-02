<?php
session_start();
if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
  header("Location: panel.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — MK</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .login-wrapper { max-width: 420px; margin: 60px auto; padding: 22px; background: #f9fafb; border-radius: 10px; border: 1px solid #e5e7eb; }
    .login-wrapper h1 { margin-bottom: 12px; }
    .login-wrapper form { display: flex; flex-direction: column; gap: 10px; }
    .login-wrapper input { padding: 10px 12px; border: 1px solid #e5e7eb; border-radius: 8px; }
  </style>
</head>
<body>
  <div class="login-wrapper container">
    <h1>Admin — Centro Automotivo MK</h1>
    <?php
      if (isset($_GET['error']) && $_GET['error'] === '1') {
        echo "<p class='alert error'>Usuário ou senha inválidos.</p>";
      } elseif (isset($_GET['logout'])) {
        echo "<p class='alert success'>Sessão encerrada.</p>";
      }
    ?>
    <form method="POST" action="auth.php">
      <label>Usuário</label>
      <input type="text" name="user" required>
      <label>Senha</label>
      <input type="password" name="pass" required>
      <button type="submit" class="btn">Entrar</button>
    </form>
    <p style="margin-top:10px;"><a href="../index.php">&larr; Voltar ao site</a></p>
  </div>
</body>
</html>
