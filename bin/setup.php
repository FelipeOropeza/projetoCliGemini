<?php

// bin/setup.php

// Este script configura o banco de dados e a tabela necessários para a aplicação.

require_once __DIR__ . '/../vendor/autoload.php';

// Carrega as variáveis de ambiente do arquivo .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$dbConfig = require __DIR__ . '/../config/database.php';

$host = $dbConfig['host'];
$dbname = $dbConfig['dbname'];
$user = $dbConfig['user'];
$password = $dbConfig['password'];
$charset = 'utf8mb4'; // Hardcoded for simplicity, can be in .env too

try {
    // 1. Conecta ao MySQL, mas não ao banco de dados específico ainda
    $pdo = new PDO("mysql:host=$host;charset=$charset", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Cria o banco de dados se ele não existir
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET $charset COLLATE utf8mb4_unicode_ci");
    echo "Banco de dados '$dbname' verificado/criado com sucesso." . PHP_EOL;

    // 3. Agora, conecta ao banco de dados específico
    $pdo->exec("USE `$dbname`");

    // 4. Define a estrutura da tabela
    $sql = "
    CREATE TABLE IF NOT EXISTS `qrcodes` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `url` TEXT NOT NULL,
        `qr_code_uri` LONGTEXT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=$charset;
    ";

    // 5. Executa a criação da tabela
    $pdo->exec($sql);

    echo "Tabela 'qrcodes' verificada/criada com sucesso." . PHP_EOL;
    echo "Setup do banco de dados concluído!" . PHP_EOL;

} catch (PDOException $e) {
    die("Erro no setup do banco de dados: " . $e->getMessage() . PHP_EOL);
}
