<?php
// ============================================================
// FILE: app/Controllers/AuthController.php
// Menangani login dan logout
// ============================================================

namespace Controllers;

use Core\Controller;
use Models\UserModel;

class AuthController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    // GET /auth/login
    public function login(): void
    {
        // Jika sudah login, redirect ke dashboard
        if (isset($_SESSION['user_id'])) {
            $this->redirect('dashboard');
        }

        $this->view('auth.login', ['title' => 'Login — ' . APP_NAME]);
    }

    // POST /auth/proses
    public function proses(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('auth/login');
        }

        $username = $this->post('username');
        $password = $this->post('password');

        // Validasi input kosong
        if (empty($username) || empty($password)) {
            $this->setFlash('danger', 'Username dan password wajib diisi.');
            $this->redirect('auth/login');
        }

        // Cari user di database
        $user = $this->userModel->findByUsername($username);

        // Verifikasi password dengan password_verify (aman dari timing attack)
        if (!$user || !password_verify($password, $user['password'])) {
            $this->setFlash('danger', 'Username atau password salah.');
            $this->redirect('auth/login');
        }

        // Login berhasil — simpan data ke session
        session_regenerate_id(true); // Cegah session fixation attack

        $_SESSION['user_id']      = $user['id'];
        $_SESSION['username']     = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['user_role']    = $user['role'];  // 'admin' atau 'staff'

        $this->setFlash('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
        $this->redirect('dashboard');
    }

    // GET /auth/logout
    public function logout(): void
    {
        // Hapus semua data session
        $_SESSION = [];
        session_destroy();

        $this->redirect('auth/login');
    }
}
