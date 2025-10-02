CREATE DATABASE IF NOT EXISTS centroautomotivo DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE centroautomotivo;

CREATE TABLE IF NOT EXISTS contatos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  mensagem TEXT NOT NULL,
  data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Usuário admin é gerido por config.php (sem tabela). Para multiusuário, crie uma tabela admins.
