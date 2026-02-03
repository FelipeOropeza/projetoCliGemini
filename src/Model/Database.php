<?php

namespace App\Model;

use PDO;
use PDOException;

class Database
{
    /**
     * @var PDO|null A instância única da conexão PDO.
     */
    private static ?PDO $instance = null;

    /**
     * O construtor é privado para prevenir a criação de instâncias diretas.
     */
    private function __construct() {}

    /**
     * O método clone é privado para prevenir a clonagem da instância.
     */
    private function __clone() {}

    /**
     * Retorna a instância única da conexão PDO.
     *
     * @return PDO
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dbConfig = require __DIR__ . '/../../config/database.php';

            $host = $dbConfig['host'];
            $dbname = $dbConfig['dbname'];
            $user = $dbConfig['user'];
            $password = $dbConfig['password'];
            $charset = $dbConfig['charset'];

            $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $user, $password, $options);
            } catch (PDOException $e) {
                // Em uma aplicação real, logaríamos este erro em vez de expô-lo.
                throw new PDOException($e->getMessage(), (int)$e->getCode());
            }
        }

        return self::$instance;
    }
}
