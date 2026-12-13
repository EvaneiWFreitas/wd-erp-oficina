<?php
use App\Core\Auth;
use App\Core\License;
use App\Services\Notifications;

$user = Auth::user();
$notifications = Notifications::all();
$license = License::status();
$appName = setting('app_name', 'W&D ERP Oficina Mecânica');
$shopName = setting('shop_name', 'W&D Oficina Mecânica');
$logo = setting('logo_path');
$current = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', '/');
$basePath = trim(base_url(), '/');
if ($basePath && str_starts_with($current, $basePath)) $current = trim(substr($current, strlen($basePath)), '/');
$active = function (string $prefix) use ($current): string {
    $prefix = trim($prefix, '/');
    return ($current === $prefix || str_starts_with($current, $prefix . '/')) ? 'active' : '';
};
$navItems = [
    ['section' => 'Principal'],
    ['module' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'speedometer2', 'route' => 'admin'],
    ['section' => 'Cadastros'],
    ['module' => 'clients', 'label' => 'Clientes', 'icon' => 'people', 'route' => 'admin/clientes'],
    ['module' => 'vehicles', 'label' => 'Veículos e Motos', 'icon' => 'car-front', 'route' => 'admin/veiculos'],
    ['module' => 'services', 'label' => 'Serviços', 'icon' => 'tools', 'route' => 'admin/servicos'],
    ['section' => 'Operação'],
    ['module' => 'work_orders', 'label' => 'Ordens de Serviço', 'icon' => 'clipboard-check', 'route' => 'admin/os'],
    ['module' => 'budgets', 'label' => 'Orçamentos', 'icon' => 'file-earmark-text', 'route' => 'admin/orcamentos'],
    ['module' => 'appointments', 'label' => 'Agendamentos', 'icon' => 'calendar-check', 'route' => 'admin/agendamentos'],
    ['section' => 'Estoque'],
    ['module' => 'inventory', 'label' => 'Peças e Estoque', 'icon' => 'box-seam', 'route' => 'admin/estoque'],
    ['module' => 'suppliers', 'label' => 'Fornecedores', 'icon' => 'truck', 'route' => 'admin/fornecedores'],
    ['module' => 'purchases', 'label' => 'Compras', 'icon' => 'cart-plus', 'route' => 'admin/compras'],
    ['section' => 'Financeiro'],
    ['module' => 'financial', 'label' => 'Contas a Receber', 'icon' => 'arrow-down-circle', 'route' => 'admin/financeiro/contas-receber'],
    ['module' => 'financial', 'label' => 'Contas a Pagar', 'icon' => 'arrow-up-circle', 'route' => 'admin/financeiro/contas-pagar'],
    ['module' => 'financial', 'label' => 'Fluxo de Caixa', 'icon' => 'graph-up-arrow', 'route' => 'admin/financeiro/fluxo'],
    ['module' => 'financial', 'label' => 'Caixa', 'icon' => 'cash-stack', 'route' => 'admin/financeiro/caixa'],
    ['module' => 'commissions', 'label' => 'Comissões', 'icon' => 'percent', 'route' => 'admin/comissoes'],
    ['section' => 'Equipe'],
    ['module' => 'employees', 'label' => 'Funcionários', 'icon' => 'person-badge', 'route' => 'admin/funcionarios'],
    ['module' => 'employees_mechanics', 'label' => 'Mecânicos', 'icon' => 'wrench-adjustable', 'route' => 'admin/mecanicos'],
    ['section' => 'Gestão'],
    ['module' => 'reports', 'label' => 'Relatórios', 'icon' => 'bar-chart-line', 'route' => 'admin/relatorios'],
    ['module' => 'users', 'label' => 'Usuários', 'icon' => 'person-gear', 'route' => 'admin/usuarios'],
    ['module' => 'settings', 'label' => 'Configurações', 'icon' => 'gear', 'route' => 'admin/configuracoes'],
    ['module' => 'settings', 'label' => 'Site Público', 'icon' => 'globe', 'route' => 'admin/site'],
    ['module' => 'license', 'label' => 'Licenciamento', 'icon' => 'shield-check', 'route' => 'admin/licenca'],
    ['module' => 'backup', 'label' => 'Backup', 'icon' => 'database', 'route' => 'admin/backup'],
    ['module' => 'audit', 'label' => 'Auditoria', 'icon' => 'shield-lock', 'route' => 'admin/auditoria'],
];
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ? $pageTitle . ' — ' : '') ?><?= e($appName) ?></title>
<script>try{var t=localStorage.getItem('wd-theme');if(t)document.documentElement.setAttribute('data-bs-theme',t);}catch(e){}</script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
<?= favicon_tags() ?>
</head>
<body>
<div class="app-shell">
  <aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
      <?php if ($logo): ?>
        <img src="<?= e(medias($logo)) ?>" alt="Logo" class="brand-logo">
      <?php else: ?>
        <span class="brand-icon"><i class="bi bi-wrench-adjustable"></i></span>
      <?php endif; ?>
      <span class="brand-text">
        <strong><?= e($shopName) ?></strong>
        <small>ERP Oficina Mecânica</small>
      </span>
    </div>
    <nav class="sidebar-nav">
      <?php foreach ($navItems as $item): ?>
        <?php if (isset($item['section'])): ?>
          <div class="nav-section"><?= e($item['section']) ?></div>
        <?php elseif (Auth::can($item['module'])): ?>
          <a class="nav-link <?= $active($item['route']) ?>" href="<?= e(url($item['route'])) ?>">
            <i class="bi bi-<?= e($item['icon']) ?>"></i><span><?= e($item['label']) ?></span>
          </a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
      <a href="<?= e(url('')) ?>" target="_blank" class="nav-link"><i class="bi bi-box-arrow-up-right"></i><span>Ver site público</span></a>
      <div class="small text-secondary px-3 py-2">v1.0 — <?= date('Y') ?></div>
    </div>
  </aside>
  <div class="app-sidebar-backdrop" id="sidebarBackdrop"></div>

  <div class="app-main">
    <header class="app-topbar">
      <button class="btn btn-icon d-lg-none" id="sidebarToggle" aria-label="Menu"><i class="bi bi-list fs-4"></i></button>
      <div class="topbar-title d-none d-md-block">
        <span class="text-secondary small"><?= e(setting('shop_name', 'Oficina')) ?></span>
      </div>
      <div class="ms-auto d-flex align-items-center gap-2">
        <button class="btn btn-icon" id="themeToggle" title="Alternar tema claro/escuro"><i class="bi bi-moon-stars"></i></button>
        <div class="dropdown">
          <button class="btn btn-icon position-relative" data-bs-toggle="dropdown" aria-expanded="false" title="Notificações">
            <i class="bi bi-bell"></i>
            <?php if ($notifications): ?><span class="notify-dot"><?= count($notifications) ?></span><?php endif; ?>
          </button>
          <div class="dropdown-menu dropdown-menu-end notification-menu shadow">
            <div class="px-3 py-2 border-bottom fw-semibold">Notificações</div>
            <?php if (!$notifications): ?>
              <div class="px-3 py-3 text-secondary small">Nenhuma notificação.</div>
            <?php endif; ?>
            <?php foreach ($notifications as $n): ?>
              <a class="dropdown-item d-flex gap-2 py-2" href="<?= e(url($n['url'])) ?>">
                <i class="bi bi-<?= e($n['icon']) ?> text-<?= e($n['color']) ?>"></i>
                <span class="small"><?= e($n['text']) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="dropdown">
          <button class="btn btn-user" data-bs-toggle="dropdown" aria-expanded="false">
            <?php if (!empty($user['photo_path'])): ?>
              <img class="avatar" src="<?= e(medias($user['photo_path'])) ?>" alt="Foto de <?= e($user['name'] ?? '') ?>">
            <?php else: ?>
              <span class="avatar"><?= e(initials($user['name'] ?? 'U')) ?></span>
            <?php endif; ?>
            <span class="d-none d-sm-block text-start">
              <span class="d-block small fw-semibold"><?= e($user['name'] ?? '') ?></span>
              <span class="d-block text-secondary" style="font-size:.72rem"><?= e(role_label($user['role'] ?? '')) ?></span>
            </span>
            <i class="bi bi-chevron-down small"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow">
            <li><a class="dropdown-item" href="<?= e(url('admin/licenca')) ?>"><i class="bi bi-shield-check me-2"></i>Licença</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="post" action="<?= e(url('logout')) ?>"><?= csrf_field() ?>
                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sair</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </header>

    <?php if ($license['valid'] && $license['expires_at'] !== null && $license['remaining_days'] <= (int)setting('license_warning_days', 15)): ?>
      <div class="alert alert-warning rounded-0 border-0 mb-0 py-2 small text-center">
        <i class="bi bi-shield-exclamation me-1"></i> Licença <?= e(License::typeLabel($license['type'])) ?> vence em <strong><?= (int)$license['remaining_days'] ?> dia(s)</strong> (<?= e(datebr($license['expires_at'])) ?>).
        <a href="<?= e(url('admin/licenca')) ?>" class="alert-link">Renovar agora</a>
      </div>
    <?php endif; ?>

    <main class="app-content">
      <?php foreach (flash_now() as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
          <?= $f['message'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
      <?php endforeach; ?>
      <?= $content ?>
      <footer class="app-footer">
        <span>© <?= date('Y') ?> <?= e($appName) ?> — todos os direitos reservados.</span>
        <span class="text-secondary">Licença: <?= e(License::typeLabel($license['type'])) ?></span>
      </footer>
    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?= $scripts ?? '' ?>
</body>
</html>
