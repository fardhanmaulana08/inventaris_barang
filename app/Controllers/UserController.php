<?php
// ============================================================
// FILE: app/Controllers/UserController.php
// Manajemen user — HANYA ADMIN
// ============================================================

namespace Controllers;

use Core\Controller;
use Models\UserModel;

class UserController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    public function index(): void
    {
        // [ROLE VALIDATION] Hanya admin yang bisa kelola user
        $this->requireAdmin();

        $this->view('user.index', [
            'title'       => 'Kelola Pengguna',
            'currentUser' => $this->getCurrentUser(),
            'isAdmin'     => true,
            'userList'    => $this->userModel->getAll(),
        ]);
    }

    public function tambah(): void
    {
        $this->requireAdmin();
        $this->view('user.form', [
            'title'       => 'Tambah Pengguna',
            'currentUser' => $this->getCurrentUser(),
            'isAdmin'     => true,
            'user'        => null,
            'mode'        => 'tambah',
        ]);
    }

    public function simpan(): void
    {
        $this->requireAdmin();

        $username = $this->post('username');
        $password = $this->post('password');

        if (empty($username) || empty($password)) {
            $this->setFlash('danger', 'Username dan password wajib diisi.');
            $this->redirect('user/tambah');
        }

        if ($this->userModel->isUsernameTaken($username)) {
            $this->setFlash('danger', 'Username sudah digunakan.');
            $this->redirect('user/tambah');
        }

        $this->userModel->create([
            'username'     => $username,
            'password'     => $password,
            'nama_lengkap' => $this->post('nama_lengkap'),
            'role'         => $this->post('role'),
        ]);

        $this->setFlash('success', 'Pengguna berhasil ditambahkan.');
        $this->redirect('user');
    }

    public function edit(int $id = 0): void
    {
        $this->requireAdmin();
        $user = $this->userModel->getById($id);
        if (!$user) { $this->setFlash('danger', 'User tidak ditemukan.'); $this->redirect('user'); }

        $this->view('user.form', [
            'title'       => 'Edit Pengguna',
            'currentUser' => $this->getCurrentUser(),
            'isAdmin'     => true,
            'user'        => $user,
            'mode'        => 'edit',
        ]);
    }

    public function update(int $id = 0): void
    {
        $this->requireAdmin();

        $username = $this->post('username');
        if ($this->userModel->isUsernameTaken($username, $id)) {
            $this->setFlash('danger', 'Username sudah digunakan.');
            $this->redirect("user/edit/{$id}");
        }

        $this->userModel->update($id, [
            'username'     => $username,
            'nama_lengkap' => $this->post('nama_lengkap'),
            'role'         => $this->post('role'),
        ]);

        // Update password jika diisi
        $newPass = $this->post('password');
        if (!empty($newPass)) {
            $this->userModel->updatePassword($id, $newPass);
        }

        $this->setFlash('success', 'Data pengguna berhasil diperbarui.');
        $this->redirect('user');
    }

    public function hapus(int $id = 0): void
    {
        $this->requireAdmin();

        // Cegah hapus diri sendiri
        if ($id === (int)$_SESSION['user_id']) {
            $this->setFlash('danger', 'Anda tidak dapat menghapus akun Anda sendiri.');
            $this->redirect('user');
        }

        // Cegah hapus admin terakhir
        $target = $this->userModel->getById($id);
        if ($target && $target['role'] === 'admin' && $this->userModel->countAdmin() <= 1) {
            $this->setFlash('danger', 'Tidak dapat menghapus admin terakhir.');
            $this->redirect('user');
        }

        $this->userModel->delete($id);
        $this->setFlash('success', 'Pengguna berhasil dihapus.');
        $this->redirect('user');
    }
}
