<?php

// public/index.php

// Carrega o autoloader do Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Carrega as variáveis de ambiente do arquivo .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Define o namespace que vamos usar
use App\Controller\QrCodeController;

// Verifica se a extensão GD está habilitada, uma dependência crítica.
if (!extension_loaded('gd')) {
    die('Erro Crítico: A extensão GD do PHP não está habilitada. Por favor, edite seu arquivo php.ini para habilitá-la.');
}

// Instancia o controller principal da aplicação
$controller = new QrCodeController();

// Chama o método principal que vai lidar com a requisição
$controller->index();
