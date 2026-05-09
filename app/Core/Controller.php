<?php
// ============================================================
// FILE: app/Core/Controller.php
// Base Controller — semua controller mewarisi kelas ini
// ============================================================

namespace Core;

class Controller
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // -----------------------------------------------------------
    // RENDER VIEW
    // Meload file view dengan data yang di-extract ke variabel lokal
    // -----------------------------------------------------------
    protected function view(string $view, array $data = []): void
    {
        // Konversi array ke variabel (misal: $data['title'] → $title)
        extract($data);

        $viewFile = VIEWS_PATH . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            die("View tidak ditemukan: {$viewFile}");
        }

        require_once $viewFile;
    }

    // -----------------------------------------------------------
    // REDIRECT
    // -----------------------------------------------------------
    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . ltrim($path, '/'));
        exit;
    }

    // -----------------------------------------------------------
    // SESSION FLASH MESSAGE
    // Simpan pesan sementara untuk ditampilkan setelah redirect
    // -----------------------------------------------------------
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    // -----------------------------------------------------------
    // ROLE VALIDATION — INTI KEAMANAN AKSES
    // Cek apakah user sudah login; jika belum, redirect ke login
    // -----------------------------------------------------------
    protected function requireLogin(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->setFlash('warning', 'Anda harus login terlebih dahulu.');
            $this->redirect('auth/login');
        }
    }

    // -----------------------------------------------------------
    // ROLE VALIDATION — CEK ROLE ADMIN
    // Hanya Admin yang boleh akses fungsi tertentu.
    // Jika bukan Admin, tampilkan halaman 403 Forbidden.
    // -----------------------------------------------------------
    protected function requireAdmin(): void
    {
        // Pastikan user sudah login dulu
        $this->requireLogin();

        // [ROLE VALIDATION] Periksa apakah role user yang tersimpan di session adalah 'admin'
        // Session 'user_role' diisi saat proses login berhasil (lihat AuthController)
        if ($_SESSION['user_role'] !== 'admin') {
            // Catat percobaan akses tidak sah ke log (opsional, bagus untuk audit)
            error_log("[AKSES DITOLAK] User ID: {$_SESSION['user_id']} mencoba akses halaman admin.");

            // Tampilkan halaman error 403 dan hentikan eksekusi
            $this->view('errors.403');
            exit;
        }
    }

    // -----------------------------------------------------------
    // HELPER: Cek apakah user yang sedang login adalah Admin
    // Digunakan di view untuk menampilkan/menyembunyikan menu
    // -----------------------------------------------------------
    protected function isAdmin(): bool
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    // -----------------------------------------------------------
    // HELPER: Ambil data user dari session
    // -----------------------------------------------------------
    protected function getCurrentUser(): array
    {
        return [
            'id'          => $_SESSION['user_id']   ?? null,
            'username'    => $_SESSION['username']   ?? null,
            'nama_lengkap'=> $_SESSION['nama_lengkap'] ?? null,
            'role'        => $_SESSION['user_role']  ?? null,
        ];
    }

    // -----------------------------------------------------------
    // HELPER: Sanitasi input untuk mencegah XSS
    // -----------------------------------------------------------
    protected function sanitize(string $input): string
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    // -----------------------------------------------------------
    // HELPER: Validasi dan ambil input POST
    // -----------------------------------------------------------
    protected function post(string $key, string $default = ''): string
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    // -----------------------------------------------------------
    // HELPER: Validasi dan ambil input GET
    // -----------------------------------------------------------
    protected function get(string $key, string $default = ''): string
    {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }
}
