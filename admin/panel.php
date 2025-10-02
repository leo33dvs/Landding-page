<?php
session_start();
require_once "guard.php";
require_once "../db/conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .panel { padding: 26px 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        thead th { background: #f3f4f6; }
        .panel-actions { display:flex; justify-content: space-between; align-items:center; gap: 10px; }
    </style>
</head>
<body>
    <div class="container panel">
        <div class="panel-actions">
            <h1>Mensagens de Contato</h1>
            <div>
                <a href="../index.php" class="btn">Ver site</a>
                <a href="logout.php" class="btn" style="background:#374151;">Sair</a>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>WhatsApp</th>
                    <th>Mensagem</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT id, nome, email, whatsapp, mensagem, data_envio FROM contatos ORDER BY data_envio DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . htmlspecialchars($row["nome"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                        
                        // Cria o link do WhatsApp
                        echo "<td>";
                        if (!empty($row["whatsapp"])) {
                            // Remove caracteres não numéricos para criar o link
                            $whatsapp_link = preg_replace('/[^0-9]/', '', $row["whatsapp"]);
                            echo "<a href='https://wa.me/55" . $whatsapp_link . "' target='_blank'>" . htmlspecialchars($row["whatsapp"]) . "</a>";
                        }
                        echo "</td>";

                        echo "<td>" . htmlspecialchars($row["mensagem"]) . "</td>";
                        echo "<td>" . $row["data_envio"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Nenhuma mensagem encontrada.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
