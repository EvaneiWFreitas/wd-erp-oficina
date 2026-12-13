<?php
declare(strict_types=1);

$router = require __DIR__ . '/app/bootstrap.php';
$router->dispatch();
