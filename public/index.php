<?php
// ============================================================
// FILE: public/index.php
// Entry Point Aplikasi — semua request masuk ke sini
// ============================================================

// Mulai session
session_start();

// Load konfigurasi utama
require_once dirname(__DIR__) . '/app/config.php';

// Load Core classes dengan autoloader sederhana
spl_autoload_register(function (string $class): void {
    // Konversi namespace ke path file
    // Contoh: Core\Database → app/Core/Database.php
    //         Controllers\AuthController → app/Controllers/AuthController.php
    $path = APP_PATH . str_replace('\\', '/', $class) . '.php';

    if (file_exists($path)) {
        require_once $path;
    }
});

// Load semua Models (agar tersedia di controller)
// Autoloader akan menangani ini, tapi kita daftarkan eksplisit untuk kejelasan
$modelsToLoad = ['UserModel', 'BarangModel', 'KategoriModel', 'SupplierModel', 'RiwayatStokModel'];
foreach ($modelsToLoad as $model) {
    $modelFile = APP_PATH . 'Models/' . $model . '.php';
    if (file_exists($modelFile)) {
        require_once $modelFile;
    }
}

// Jalankan aplikasi — Router akan parse URL dan dispatch ke Controller
require_once APP_PATH . 'Core/App.php';
new \Core\App();
