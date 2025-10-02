<?php
// Conexão com MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "centroautomotivo";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("Erro na conexão: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>
