<?php
session_start();
require_once "config.php";

$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';

// Verificação simples e direta (NÃO USE EM PRODUÇÃO)
if ($user === $ADMIN_USER && $pass === $ADMIN_PASS) {
    $_SESSION['admin_logged'] = true;
    header("Location: panel.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
?>
