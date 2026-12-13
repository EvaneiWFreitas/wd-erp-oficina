<?php
/**
 * Configuração de exemplo. O instalador gera config/config.php.
 */
return [
    'app' => [
        'name' => 'W&D ERP Oficina Mecânica',
        'timezone' => 'America/Sao_Paulo',
        'debug' => false,
        'per_page' => 15,
    ],
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'wd_erp_oficina',
        'user' => 'root',
        'pass' => '',
    ],
    'license' => [
        'secret' => 'TROQUE-ESTE-SEGREDO',
        'trial_days' => 30,
    ],
    'uploads' => [
        'max_mb' => 8,
        'dir' => __DIR__ . '/../uploads',
    ],
];
