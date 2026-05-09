<?php
// ============================================================
// FILE: app/Controllers/SupplierController.php
// ============================================================
namespace Controllers;
use Core\Controller;
use Models\SupplierModel;

class SupplierController extends Controller
{
    private SupplierModel $model;
    public function __construct() { parent::__construct(); $this->model = new SupplierModel(); }

    public function index(): void
    {
        $this->requireAdmin();
        $this->view('supplier.index', ['title' => 'Kelola Supplier', 'currentUser' => $this->getCurrentUser(), 'isAdmin' => true, 'list' => $this->model->getAll()]);
    }

    public function tambah(): void { $this->requireAdmin(); $this->view('supplier.form', ['title' => 'Tambah Supplier', 'currentUser' => $this->getCurrentUser(), 'isAdmin' => true, 'item' => null, 'mode' => 'tambah']); }

    public function simpan(): void
    {
        $this->requireAdmin();
        $this->model->create(['nama' => $this->post('nama'), 'kontak' => $this->post('kontak'), 'alamat' => $this->post('alamat'), 'email' => $this->post('email')]);
        $this->setFlash('success', 'Supplier berhasil ditambahkan.');
        $this->redirect('supplier');
    }

    public function edit(int $id = 0): void
    {
        $this->requireAdmin();
        $this->view('supplier.form', ['title' => 'Edit Supplier', 'currentUser' => $this->getCurrentUser(), 'isAdmin' => true, 'item' => $this->model->getById($id), 'mode' => 'edit']);
    }

    public function update(int $id = 0): void
    {
        $this->requireAdmin();
        $this->model->update($id, ['nama' => $this->post('nama'), 'kontak' => $this->post('kontak'), 'alamat' => $this->post('alamat'), 'email' => $this->post('email')]);
        $this->setFlash('success', 'Supplier berhasil diperbarui.');
        $this->redirect('supplier');
    }

    public function hapus(int $id = 0): void
    {
        $this->requireAdmin();
        $this->model->delete($id);
        $this->setFlash('success', 'Supplier berhasil dihapus.');
        $this->redirect('supplier');
    }
}
