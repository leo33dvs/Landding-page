<?php include("includes/header.php"); ?>
<?php include("db/conexao.php"); ?>

<section class="container contato">
  <h1>Fale Conosco</h1>
  <p>Preencha o formulário e retornaremos o mais rápido possível.</p>

  <?php
  $msg = "";
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $whatsapp = trim($_POST['whatsapp'] ?? ""); // Pega o WhatsApp
    $mensagem = trim($_POST['mensagem'] ?? "");
    $hp = $_POST['website'] ?? ""; // honeypot

    if ($hp !== "") {
      $msg = "<p class='alert error'>Falha no envio. Tente novamente.</p>";
    } else if ($nome && filter_var($email, FILTER_VALIDATE_EMAIL) && $mensagem) {
      // Atualiza a query para incluir o WhatsApp
      $stmt = mysqli_prepare($conn, "INSERT INTO contatos (nome, email, mensagem, whatsapp) VALUES (?, ?, ?, ?)");
      // Adiciona o 's' para a nova string e a variável $whatsapp
      mysqli_stmt_bind_param($stmt, "ssss", $nome, $email, $mensagem, $whatsapp);
      if (mysqli_stmt_execute($stmt)) {
        $msg = "<p class='alert success'>Mensagem enviada com sucesso!</p>";
      } else {
        $msg = "<p class='alert error'>Erro ao enviar. Tente mais tarde.</p>";
      }
      mysqli_stmt_close($stmt);
    } else {
      $msg = "<p class='alert error'>Preencha todos os campos corretamente.</p>";
    }
  }
  echo $msg;
  ?>

  <form method="POST" action="">
    <label>Nome</label>
    <input type="text" name="nome" placeholder="Seu nome" required>

    <label>E-mail</label>
    <input type="email" name="email" placeholder="Seu e-mail" required>

    <label>WhatsApp (Opcional)</label>
    <input type="tel" name="whatsapp" placeholder="(XX) XXXXX-XXXX">

    <label>Mensagem</label>
    <textarea name="mensagem" placeholder="Como podemos ajudar?" required></textarea>

    <!-- Honeypot (para bots) -->
    <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">

    <button type="submit" class="btn">Enviar</button>
  </form>
</section>

<?php include("includes/footer.php"); ?>
