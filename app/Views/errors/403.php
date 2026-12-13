<?php http_response_code(403); ?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>403 — Acesso negado</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh;background:var(--bs-body-bg)">
<div class="text-center p-4">
  <div class="display-1 text-primary mb-2"><i class="bi bi-shield-lock"></i></div>
  <h1 class="h3">Acesso negado</h1>
  <p class="text-secondary">Seu usuário não possui permissão para acessar este módulo<?= isset($module) ? ' (' . e($module) . ')' : '' ?>.</p>
  <a href="<?= e(url('admin')) ?>" class="btn btn-primary">Voltar ao painel</a>
</div>
</body>
</html>
