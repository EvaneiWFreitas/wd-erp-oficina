<?php
$appName = setting('app_name', 'W&D ERP Oficina Mecânica');
$shopName = setting('shop_name', 'W&D Oficina Mecânica');
$logo = setting('logo_path');
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Login') ?> — <?= e($appName) ?></title>
<script>try{var t=localStorage.getItem('wd-theme');if(t)document.documentElement.setAttribute('data-bs-theme',t);}catch(e){}</script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
<?= favicon_tags() ?>
</head>
<body class="auth-body">
<div class="auth-bg"></div>
<div class="auth-wrap">
  <div class="auth-card shadow-lg">
    <div class="text-center mb-4">
      <?php if ($logo): ?>
        <img src="<?= e(medias($logo)) ?>" alt="Logo" style="height:64px" class="mb-3">
      <?php else: ?>
        <div class="auth-logo mb-3"><i class="bi bi-wrench-adjustable"></i></div>
      <?php endif; ?>
      <h1 class="h4 mb-1"><?= e($shopName) ?></h1>
      <p class="text-secondary small mb-0"><?= e($appName) ?></p>
    </div>
    <?php foreach (flash_now() as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?> py-2 small"><?= $f['message'] ?></div>
    <?php endforeach; ?>
    <?= $content ?>
  </div>
  <div class="text-center text-secondary small mt-3">
    <a href="<?= e(url('')) ?>" class="link-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar ao site</a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
