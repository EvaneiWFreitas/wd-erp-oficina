<?php
// Roteador para o servidor embutido do PHP: php -S localhost:8081 router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;
if ($path !== '/' && is_file($file) && basename($file) !== 'index.php') {
    return false;
}
require __DIR__ . '/index.php';
