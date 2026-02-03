<?php

namespace App\Controller;

use App\Model\QrCodeModel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;

class QrCodeController
{
    private QrCodeModel $model;

    public function __construct()
    {
        $this->model = new QrCodeModel();
    }

    /**
     * Ponto de entrada principal. Gerencia requisições GET e POST.
     */
    public function index(): void
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePostRequest();
        } else {
            $this->handleGetRequest();
        }
    }

    /**
     * Lida com a exibição da página principal (GET).
     */
    private function handleGetRequest(): void
    {
        $qrcodes = $this->model->getAll();
        $this->render('home', ['qrcodes' => $qrcodes]);
    }

    /**
     * Lida com a submissão do formulário para criar um novo QR code (POST).
     */
    private function handlePostRequest(): void
    {
        $url = $_POST['url'] ?? '';

        if (empty($url)) {
            $qrcodes = $this->model->getAll();
            $this->render('home', [
                'qrcodes' => $qrcodes,
                'error' => 'O campo URL ou Texto não pode estar vazio.'
            ]);
            return;
        }

        try {
            $qrCode = new QrCode($url, 
                new Encoding('UTF-8'), 
                errorCorrectionLevel: ErrorCorrectionLevel::Low, 
                size: 300, 
                margin: 10, 
                roundBlockSizeMode: RoundBlockSizeMode::Margin,
            );
    
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            $qrCodeUri = $result->getDataUri();

            $this->model->add($url, $qrCodeUri);

            // Redireciona para a página inicial para evitar reenvio do formulário
            header('Location: /');
            exit;

        } catch (\Exception $e) {
            $qrcodes = $this->model->getAll();
            $this->render('home', [
                'qrcodes' => $qrcodes,
                'error' => 'Ocorreu um erro ao gerar o QR Code: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Renderiza um arquivo de View, passando dados para ele.
     *
     * @param string $viewName O nome do arquivo da view (sem .php)
     * @param array $data Os dados a serem extraídos para a view.
     */
    private function render(string $viewName, array $data = []): void
    {
        // Extrai o array de dados em variáveis individuais
        extract($data);

        // Inclui o arquivo da view
        require __DIR__ . '/../View/' . $viewName . '.php';
    }
}
