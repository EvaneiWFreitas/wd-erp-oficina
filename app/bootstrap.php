<?php
/**
 * W&D ERP Oficina Mecânica - Bootstrap
 */
define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/app/Core/helpers.php';

spl_autoload_register(function (string $class): void {
    if (!str_starts_with($class, 'App\\')) return;
    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) require $file;
});

if (!is_installed()) {
    header('Location: ' . url('install.php'));
    exit;
}

$appCfg = config('app');
date_default_timezone_set($appCfg['timezone'] ?? 'America/Sao_Paulo');

if (!empty($appCfg['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', ROOT_PATH . '/storage/logs/php-error.log');
}

$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => base_url() ?: '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => $secure,
]);
session_name('WDERPSESS');
session_start();

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

App\Core\CSRF::enforce();

set_exception_handler(function (Throwable $e) {
    error_log('[WD ERP] ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if (config('app.debug')) {
        echo '<pre style="padding:20px;font-family:monospace">' . e($e->getMessage()) . "\n\n" . e($e->getTraceAsString()) . '</pre>';
        return;
    }
    \App\Core\View::render('errors/500', [], null);
});

$router = new App\Core\Router();
require ROOT_PATH . '/app/routes.php';
return $router;
