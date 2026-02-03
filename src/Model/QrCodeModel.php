<?php

namespace App\Model;

use PDO;

class QrCodeModel
{
    private PDO $pdo;

    public function __construct()
    {
        // Obtém a instância da conexão PDO a partir da nossa classe Database
        $this->pdo = Database::getInstance();
    }

    /**
     * Retorna todos os QR codes salvos do banco de dados.
     *
     * @return array
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT id, url, qr_code_uri, created_at FROM qrcodes ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    /**
     * Adiciona um novo QR code ao banco de dados.
     *
     * @param string $url O texto ou URL do QR code.
     * @param string $qrCodeDataUri O QR code gerado em formato Data URI.
     * @return bool
     */
    public function add(string $url, string $qrCodeDataUri): bool
    {
        $sql = "INSERT INTO qrcodes (url, qr_code_uri) VALUES (:url, :qr_code_uri)";
        
        $stmt = $this->pdo->prepare($sql);
        
        $stmt->bindValue(':url', $url);
        $stmt->bindValue(':qr_code_uri', $qrCodeDataUri);
        
        return $stmt->execute();
    }
}
