<?php
// ============================================================
// FILE: app/config.php
// Konfigurasi global aplikasi
// ============================================================

// Deteksi base URL secara otomatis
define('BASE_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . $_SERVER['HTTP_HOST']
    . rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\')
    . '/');

// Konfigurasi Database
define('DB_HOST',    'localhost');
define('DB_NAME',    'inventaris_db');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// Konfigurasi Aplikasi
define('APP_NAME',       'WareTrack');
define('APP_VERSION',    '1.0.0');
define('STOK_MINIMUM',   10);   // Threshold stok rendah

// Path konstanta
define('APP_PATH',    dirname(__DIR__) . '/app/');
define('PUBLIC_PATH', dirname(__DIR__) . '/public/');
define('VIEWS_PATH',  APP_PATH . 'Views/');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error reporting (set ke 0 di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
