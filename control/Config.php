<?php

if (isset($_SERVER['HTTP_HOST'])) {
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $scriptDir = str_replace('\\', '/', $scriptDir);
    $baseUrl = $protocol . $host . rtrim($scriptDir, '/') . '/';
} else {
    $baseUrl = 'http://localhost/AppCompleta/';
}
define('BASE_URL', $baseUrl);

// Credenciales de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'electroshop_db');
define('DB_USER', 'electroshop');
define('DB_PASS', 'ElectroShop2026!');

// Datos de la aplicación
define('APP_NAME',    'ElectroShop');
define('APP_VERSION', '2.0');
