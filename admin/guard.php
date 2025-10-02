<?php
// Inicia a sessão apenas se nenhuma sessão já estiver ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se não estiver logado, redireciona para a página de login
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
  header("Location: login.php");
  exit;
}
?>
