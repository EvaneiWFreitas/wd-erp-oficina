<?php
$shopName = setting('shop_name', 'W&D Oficina Mecânica');
$whats = preg_replace('/\D/', '', setting('shop_whatsapp', ''));
$phone = setting('shop_phone', '');
$email = setting('shop_email', '');
$address = setting('shop_address', '');
$city = setting('shop_city', '');
$state = setting('shop_state', '');
$logo = setting('logo_path');
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? $shopName) ?></title>
<script>try{var t=localStorage.getItem('wd-theme');if(t)document.documentElement.setAttribute('data-bs-theme',t);else document.documentElement.setAttribute('data-bs-theme','light');}catch(e){}</script>
<meta name="description" content="<?= e(setting('site_banner_subtitle', 'Manutenção de automóveis e motocicletas com qualidade e transparência.')) ?>">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
<?= favicon_tags() ?>
</head>
<body class="site-body">
<nav class="navbar navbar-expand-lg site-navbar fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('')) ?>">
      <?php if ($logo): ?>
        <img src="<?= e(medias($logo)) ?>" alt="Logo" style="height:42px">
      <?php else: ?>
        <span class="site-brand-icon"><i class="bi bi-wrench-adjustable"></i></span>
      <?php endif; ?>
      <span><strong><?= e($shopName) ?></strong><small class="d-block">Oficina Mecânica</small></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="siteNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link" href="<?= e(url('')) ?>#sobre">Sobre</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('')) ?>#servicos">Serviços</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('')) ?>#motos">Motocicletas</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('')) ?>#estrutura">Estrutura</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('')) ?>#contato">Contato</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-brand" href="<?= e(url('')) ?>#agendamento"><i class="bi bi-calendar-plus me-1"></i>Agendar</a></li>
        <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-lg-1" href="<?= e(url('login')) ?>" title="Acesso administrativo"><i class="bi bi-lock"></i></a></li>
      </ul>
    </div>
  </div>
</nav>
<?php foreach (flash_now() as $f): ?>
  <div class="position-fixed top-0 start-50 translate-middle-x mt-5 pt-4" style="z-index:2000;width:min(560px,92vw)">
    <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show shadow"><?= $f['message'] ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
  </div>
<?php endforeach; ?>
<?= $content ?>
<footer class="site-footer">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-4">
        <h5 class="mb-2"><?= e($shopName) ?></h5>
        <p class="text-secondary small mb-2"><?= e(setting('shop_about', '')) ?></p>
        <div class="d-flex gap-2">
          <?php if ($whats): ?><a class="btn btn-sm btn-outline-light" href="https://wa.me/55<?= e($whats) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i></a><?php endif; ?>
          <?php if (setting('instagram')): ?><a class="btn btn-sm btn-outline-light" href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a><?php endif; ?>
          <?php if (setting('facebook')): ?><a class="btn btn-sm btn-outline-light" href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a><?php endif; ?>
          <?php if ($email): ?><a class="btn btn-sm btn-outline-light" href="mailto:<?= e($email) ?>"><i class="bi bi-envelope"></i></a><?php endif; ?>
        </div>
      </div>
      <div class="col-lg-3">
        <h6 class="text-uppercase small text-secondary">Contato</h6>
        <ul class="list-unstyled small">
          <?php if ($phone): ?><li class="mb-2"><i class="bi bi-telephone me-2"></i><?= e($phone) ?></li><?php endif; ?>
          <?php if ($whats): ?><li class="mb-2"><i class="bi bi-whatsapp me-2"></i><?= e(setting('shop_whatsapp')) ?></li><?php endif; ?>
          <?php if ($email): ?><li class="mb-2"><i class="bi bi-envelope me-2"></i><?= e($email) ?></li><?php endif; ?>
          <?php if ($address): ?><li class="mb-2"><i class="bi bi-geo-alt me-2"></i><?= e($address) ?><?= $city ? ', ' . e($city) : '' ?><?= $state ? '/' . e($state) : '' ?></li><?php endif; ?>
        </ul>
      </div>
      <div class="col-lg-3">
        <h6 class="text-uppercase small text-secondary">Horário</h6>
        <div class="small text-secondary" style="white-space:pre-line"><?= e(setting('shop_hours', '')) ?></div>
      </div>
      <div class="col-lg-2">
        <h6 class="text-uppercase small text-secondary">Acesso</h6>
        <a class="btn btn-brand btn-sm w-100" href="<?= e(url('login')) ?>"><i class="bi bi-lock me-1"></i>Área restrita</a>
      </div>
    </div>
    <hr class="my-4 opacity-25">
    <div class="d-flex flex-wrap justify-content-between text-secondary small gap-2">
      <span>© <?= date('Y') ?> <?= e($shopName) ?>. Todos os direitos reservados.</span>
      <span>ERP W&amp;D — Gestão para oficinas mecânicas</span>
    </div>
  </div>
</footer>
<a class="whatsapp-float" href="https://wa.me/55<?= e($whats ?: '5500000000000') ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?= $scripts ?? '' ?>
</body>
</html>
