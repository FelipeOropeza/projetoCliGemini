<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gerador de QR Code</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 800px;
        }
        .qr-code-card {
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h1 class="card-title text-center mb-4">Gerador de QR Code</h1>
                <form method="POST" action="/">
                    <div class="mb-3">
                        <label for="url" class="form-label">URL ou Texto</label>
                        <input type="text" class="form-control" id="url" name="url" placeholder="https://exemplo.com" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Gerar e Salvar QR Code</button>
                    </div>
                </form>
                 <?php if (isset($error)): ?>
                    <div class="alert alert-danger mt-4"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <hr>

        <h2 class="text-center mb-4">QR Codes Salvos</h2>

        <div class="row">
            <?php if (empty($qrcodes)): ?>
                <p class="text-center text-muted">Nenhum QR code foi gerado ainda.</p>
            <?php else: ?>
                <?php foreach ($qrcodes as $item): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm qr-code-card">
                            <img src="<?= htmlspecialchars($item['qr_code_uri']) ?>" class="card-img-top p-3" alt="QR Code">
                            <div class="card-body d-flex flex-column">
                                <p class="card-text flex-grow-1">
                                    <strong>URL:</strong> <?= htmlspecialchars($item['url']) ?>
                                </p>
                                <a href="<?= htmlspecialchars($item['qr_code_uri']) ?>" download="qrcode-<?= htmlspecialchars($item['id']) ?>.png" class="btn btn-sm btn-success mt-auto">Download</a>
                            </div>
                            <div class="card-footer text-muted">
                                <small>Criado em: <?= date('d/m/Y H:i', strtotime($item['created_at'])) ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
