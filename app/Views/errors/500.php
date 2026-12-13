<?php http_response_code(500); ?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Erro interno</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh;background:#f4f6fb">
<div class="text-center p-4">
  <div class="display-1 text-danger mb-2"><i class="bi bi-exclamation-octagon"></i></div>
  <h1 class="h3">Erro interno do sistema</h1>
  <p class="text-secondary">Ocorreu um erro inesperado. A equipe técnica foi notificada.<br>Consulte os logs em <code>storage/logs</code>.</p>
  <a href="<?= e(url('')) ?>" class="btn btn-primary">Tentar novamente</a>
</div>
</body>
</html>
