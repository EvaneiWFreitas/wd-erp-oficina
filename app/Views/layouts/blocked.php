<?php
$shopName = setting('shop_name', 'W&D Oficina Mecânica');
$whats = preg_replace('/\D/', '', setting('shop_whatsapp', ''));
$phone = setting('shop_phone', '');
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Site bloqueado — <?= e($shopName) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
<?= favicon_tags() ?>
</head>
<body class="auth-body">
<div class="auth-wrap py-4">
  <div class="card border-0 shadow-lg" style="max-width:760px;width:100%">
    <div class="card-body p-4 p-md-5">
      <h1 class="h4 mb-1"><i class="bi bi-shield-lock text-danger me-2"></i>Acesso bloqueado</h1>
      <p class="text-secondary"><?= e($shopName) ?></p>
      <?= $content ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
