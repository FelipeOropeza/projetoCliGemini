<?php

// config/database.php

// Este arquivo lê as variáveis de ambiente carregadas pelo Dotenv.
return [
    'host' => $_ENV['DB_HOST'] ?? 'localhost',
    'dbname' => $_ENV['DB_DATABASE'] ?? 'qrcode_generator',
    'user' => $_ENV['DB_USERNAME'] ?? 'root',
    'password' => $_ENV['DB_PASSWORD'] ?? '',
    'charset' => 'utf8mb4'
];

