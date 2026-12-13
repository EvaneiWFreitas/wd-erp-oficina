<?php
define('ROOT_PATH', __DIR__);
require ROOT_PATH . '/app/Core/helpers.php';
spl_autoload_register(function (string $class): void {
    if (!str_starts_with($class, 'App\\')) return;
    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) require $file;
});
session_start();

use App\Core\Installer;

$installed = is_installed();
if ($installed) {
    try {
        $pdo = App\Core\Database::pdo();
        $hasUsers = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
    } catch (Throwable $e) {
        $hasUsers = false;
    }
    if ($hasUsers) {
        $done = true;
    }
}

$errors = [];
$success = null;

if (!isset($done) && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hash_equals($_SESSION['install_csrf'] ?? '', $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Sessão expirada. Recarregue a página.';
    }
    $db = [
        'host' => trim($_POST['host'] ?? 'localhost'),
        'port' => (int)($_POST['port'] ?? 3306),
        'name' => trim($_POST['dbname'] ?? 'wd_erp_oficina'),
        'user' => trim($_POST['dbuser'] ?? 'root'),
        'pass' => (string)($_POST['dbpass'] ?? ''),
    ];
    $admin = [
        'name' => trim($_POST['admin_name'] ?? ''),
        'email' => strtolower(trim($_POST['admin_email'] ?? '')),
        'password' => (string)($_POST['admin_password'] ?? ''),
    ];
    $confirm = (string)($_POST['admin_password_confirm'] ?? '');
    $shop = ['name' => trim($_POST['shop_name'] ?? '')];

    if ($admin['name'] === '') $errors[] = 'Informe o nome do administrador.';
    if (!filter_var($admin['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Informe um e-mail válido para o administrador.';
    if (strlen($admin['password']) < 8) $errors[] = 'A senha do administrador deve ter no mínimo 8 caracteres.';
    if ($admin['password'] !== $confirm) $errors[] = 'A confirmação de senha não confere.';
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $db['name'])) $errors[] = 'O nome do banco deve conter apenas letras, números e underline.';

    if (!$errors) {
        try {
            $result = Installer::install($db, $admin, $shop);
            $success = $result;
        } catch (Throwable $e) {
            $errors[] = 'Falha na instalação: ' . $e->getMessage();
        }
    }
}

if (empty($_SESSION['install_csrf'])) $_SESSION['install_csrf'] = bin2hex(random_bytes(32));
$token = $_SESSION['install_csrf'];
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Instalação — W&D ERP Oficina Mecânica</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="icon" type="image/svg+xml" href="<?= e(asset('favicon.svg')) ?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('favicon.png')) ?>">
<style>
body{min-height:100vh;background:radial-gradient(circle at 15% 10%,#12335d,#0a1628 55%,#050b14);color:#e8eef7;display:flex;align-items:center;padding:32px 0}
.card-install{max-width:960px;margin:auto;background:#0f1d31;border:1px solid #24395a;border-radius:20px;box-shadow:0 30px 80px rgba(0,0,0,.5)}
.brand-mark{width:64px;height:64px;border-radius:16px;display:grid;place-items:center;background:linear-gradient(135deg,#0d6efd,#17c3b2);font-size:30px}
.form-control,.form-select{background:#0b1728;border-color:#2b4164;color:#e8eef7}
.form-control:focus,.form-select:focus{background:#0b1728;color:#fff;border-color:#3f7bd1;box-shadow:0 0 0 .2rem rgba(13,110,253,.2)}
label{font-size:.85rem;color:#a9bad4;font-weight:600}
.section-title{font-size:.75rem;text-transform:uppercase;letter-spacing:.14em;color:#5f7ca3;margin:22px 0 10px}
</style>
</head>
<body>
<div class="container">
<div class="card-install p-4 p-md-5">
  <div class="d-flex align-items-center gap-3 mb-4">
    <div class="brand-mark"><i class="bi bi-wrench-adjustable text-white"></i></div>
    <div>
      <h1 class="h4 mb-1">W&amp;D ERP Oficina Mecânica</h1>
      <p class="mb-0 text-secondary">Assistente de instalação</p>
    </div>
  </div>

<?php if (!empty($done)): ?>
  <div class="alert alert-info d-flex gap-2"><i class="bi bi-info-circle-fill"></i>
    <div>O sistema já está instalado. Por segurança, o instalador está bloqueado.<br>
    <a href="<?= e(url('login')) ?>" class="btn btn-primary btn-sm mt-2"><i class="bi bi-box-arrow-in-right me-1"></i>Ir para o login</a></div>
  </div>
  <p class="text-secondary small mb-0">Para reinstalar, remova o arquivo <code>config/config.php</code> e acesse novamente.</p>
<?php elseif ($success): ?>
  <div class="alert alert-success"><i class="bi bi-check-circle-fill me-1"></i> Instalação concluída com sucesso!</div>
  <div class="row g-3">
    <div class="col-lg-7">
      <div class="p-3 rounded" style="background:#0b1728;border:1px solid #2b4164">
        <div class="small text-secondary mb-1">Código da instalação</div>
        <div class="fs-5 fw-semibold"><?= e($success['install_id']) ?></div>
        <div class="small text-secondary mt-2">Período de avaliação até</div>
        <div class="fw-semibold"><?= e(datetimebr($success['expires'])) ?></div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="p-3 rounded" style="background:#0b1728;border:1px solid #2b4164">
        <div class="small text-secondary">Administrador</div>
        <div class="fw-semibold"><?= e($admin_email ?? '') ?></div>
        <div class="small text-secondary mt-1">Use a senha cadastrada para entrar.</div>
      </div>
    </div>
  </div>
  <a href="<?= e(url('login')) ?>" class="btn btn-primary mt-4"><i class="bi bi-box-arrow-in-right me-1"></i>Acessar o sistema</a>
<?php else: ?>
  <?php foreach ($errors as $err): ?>
    <div class="alert alert-danger py-2"><?= e($err) ?></div>
  <?php endforeach; ?>
  <form method="post" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
    <div class="section-title">1. Banco de dados MySQL / MariaDB</div>
    <div class="row g-3">
      <div class="col-md-5"><label class="form-label">Host</label><input class="form-control" name="host" value="<?= e($_POST['host'] ?? 'localhost') ?>" required></div>
      <div class="col-md-3"><label class="form-label">Porta</label><input class="form-control" name="port" value="<?= e($_POST['port'] ?? '3306') ?>" required></div>
      <div class="col-md-4"><label class="form-label">Banco de dados</label><input class="form-control" name="dbname" value="<?= e($_POST['dbname'] ?? 'wd_erp_oficina') ?>" required></div>
      <div class="col-md-6"><label class="form-label">Usuário</label><input class="form-control" name="dbuser" value="<?= e($_POST['dbuser'] ?? 'root') ?>" required></div>
      <div class="col-md-6"><label class="form-label">Senha (vazia no XAMPP padrão)</label><input class="form-control" type="password" name="dbpass" value="<?= e($_POST['dbpass'] ?? '') ?>"></div>
    </div>

    <div class="section-title">2. Dados da oficina</div>
    <div class="row g-3">
      <div class="col-md-12"><label class="form-label">Nome da oficina</label><input class="form-control" name="shop_name" value="<?= e($_POST['shop_name'] ?? 'W&D Oficina Mecânica') ?>" required></div>
    </div>

    <div class="section-title">3. Administrador principal</div>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Nome</label><input class="form-control" name="admin_name" value="<?= e($_POST['admin_name'] ?? '') ?>" required></div>
      <div class="col-md-6"><label class="form-label">E-mail</label><input class="form-control" type="email" name="admin_email" value="<?= e($_POST['admin_email'] ?? '') ?>" required></div>
      <div class="col-md-6"><label class="form-label">Senha (mínimo 8 caracteres)</label><input class="form-control" type="password" name="admin_password" required></div>
      <div class="col-md-6"><label class="form-label">Confirmar senha</label><input class="form-control" type="password" name="admin_password_confirm" required></div>
    </div>

    <button class="btn btn-primary mt-4 px-4"><i class="bi bi-download me-1"></i>Instalar sistema</button>
    <p class="small text-secondary mt-3 mb-0">Requisitos: PHP 8.2+, extensões PDO MySQL, mbstring, openssl, fileinfo. MySQL/MariaDB ativo.</p>
  </form>
<?php endif; ?>
</div>
</div>
</body>
</html>
