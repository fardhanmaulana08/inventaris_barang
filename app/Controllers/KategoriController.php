<?php
// ============================================================
// FILE: app/Controllers/KategoriController.php
// ============================================================
namespace Controllers;
use Core\Controller;
use Models\KategoriModel;

class KategoriController extends Controller
{
    private KategoriModel $model;
    public function __construct() { parent::__construct(); $this->model = new KategoriModel(); }

    public function index(): void
    {
        $this->requireAdmin();
        $this->view('kategori.index', [
            'title' => 'Kelola Kategori', 'currentUser' => $this->getCurrentUser(),
            'isAdmin' => true, 'list' => $this->model->getAll(),
        ]);
    }

    public function tambah(): void { $this->requireAdmin(); $this->view('kategori.form', ['title' => 'Tambah Kategori', 'currentUser' => $this->getCurrentUser(), 'isAdmin' => true, 'item' => null, 'mode' => 'tambah']); }

    public function simpan(): void
    {
        $this->requireAdmin();
        $this->model->create(['nama' => $this->post('nama'), 'deskripsi' => $this->post('deskripsi')]);
        $this->setFlash('success', 'Kategori berhasil ditambahkan.');
        $this->redirect('kategori');
    }

    public function edit(int $id = 0): void
    {
        $this->requireAdmin();
        $this->view('kategori.form', ['title' => 'Edit Kategori', 'currentUser' => $this->getCurrentUser(), 'isAdmin' => true, 'item' => $this->model->getById($id), 'mode' => 'edit']);
    }

    public function update(int $id = 0): void
    {
        $this->requireAdmin();
        $this->model->update($id, ['nama' => $this->post('nama'), 'deskripsi' => $this->post('deskripsi')]);
        $this->setFlash('success', 'Kategori berhasil diperbarui.');
        $this->redirect('kategori');
    }

    public function hapus(int $id = 0): void
    {
        $this->requireAdmin();
        if ($this->model->countBarang($id) > 0) {
            $this->setFlash('danger', 'Kategori tidak bisa dihapus karena masih digunakan oleh barang.');
            $this->redirect('kategori');
        }
        $this->model->delete($id);
        $this->setFlash('success', 'Kategori berhasil dihapus.');
        $this->redirect('kategori');
    }
}
