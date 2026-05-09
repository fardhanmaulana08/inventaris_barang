<?php
// ============================================================
// FILE: app/Controllers/BarangController.php
// CRUD Barang — hanya Admin yang boleh Create/Update/Delete
// Staff hanya bisa melihat daftar barang
// ============================================================

namespace Controllers;

use Core\Controller;
use Models\BarangModel;
use Models\KategoriModel;
use Models\SupplierModel;

class BarangController extends Controller
{
    private BarangModel   $barangModel;
    private KategoriModel $kategoriModel;
    private SupplierModel $supplierModel;

    public function __construct()
    {
        parent::__construct();
        $this->barangModel   = new BarangModel();
        $this->kategoriModel = new KategoriModel();
        $this->supplierModel = new SupplierModel();
    }

    // GET /barang — Semua user yang login boleh lihat
    public function index(): void
    {
        $this->requireLogin();

        $barangList = $this->barangModel->getAllWithRelations();

        $this->view('barang.index', [
            'title'       => 'Data Barang',
            'currentUser' => $this->getCurrentUser(),
            'isAdmin'     => $this->isAdmin(),
            'barangList'  => $barangList,
            'threshold'   => STOK_MINIMUM,
        ]);
    }

    // GET /barang/tambah — HANYA ADMIN
    public function tambah(): void
    {
        // [ROLE VALIDATION] Hanya Admin yang bisa menambah barang
        $this->requireAdmin();

        $this->view('barang.form', [
            'title'         => 'Tambah Barang',
            'currentUser'   => $this->getCurrentUser(),
            'isAdmin'       => true,
            'kategoriList'  => $this->kategoriModel->getAll(),
            'supplierList'  => $this->supplierModel->getAll(),
            'barang'        => null,
            'mode'          => 'tambah',
        ]);
    }

    // POST /barang/simpan — HANYA ADMIN
    public function simpan(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('barang');
        }

        $kode = strtoupper($this->post('kode_barang'));

        if ($this->barangModel->isKodeTaken($kode)) {
            $this->setFlash('danger', 'Kode barang sudah digunakan.');
            $this->redirect('barang/tambah');
        }

        $this->barangModel->create([
            'nama'        => $this->post('nama'),
            'kode_barang' => $kode,
            'stok'        => (int)$this->post('stok'),
            'harga'       => (float)str_replace(',', '', $this->post('harga')),
            'id_kategori' => $this->post('id_kategori'),
            'id_supplier' => $this->post('id_supplier'),
        ]);

        $this->setFlash('success', 'Barang berhasil ditambahkan.');
        $this->redirect('barang');
    }

    // GET /barang/edit/{id} — HANYA ADMIN
    public function edit(int $id = 0): void
    {
        $this->requireAdmin();

        $barang = $this->barangModel->getById($id);
        if (!$barang) {
            $this->setFlash('danger', 'Barang tidak ditemukan.');
            $this->redirect('barang');
        }

        $this->view('barang.form', [
            'title'        => 'Edit Barang',
            'currentUser'  => $this->getCurrentUser(),
            'isAdmin'      => true,
            'kategoriList' => $this->kategoriModel->getAll(),
            'supplierList' => $this->supplierModel->getAll(),
            'barang'       => $barang,
            'mode'         => 'edit',
        ]);
    }

    // POST /barang/update/{id} — HANYA ADMIN
    public function update(int $id = 0): void
    {
        $this->requireAdmin();

        $kode = strtoupper($this->post('kode_barang'));

        if ($this->barangModel->isKodeTaken($kode, $id)) {
            $this->setFlash('danger', 'Kode barang sudah digunakan oleh barang lain.');
            $this->redirect("barang/edit/{$id}");
        }

        $this->barangModel->update($id, [
            'nama'        => $this->post('nama'),
            'kode_barang' => $kode,
            'harga'       => (float)str_replace(',', '', $this->post('harga')),
            'id_kategori' => $this->post('id_kategori'),
            'id_supplier' => $this->post('id_supplier'),
        ]);

        $this->setFlash('success', 'Data barang berhasil diperbarui.');
        $this->redirect('barang');
    }

    // GET /barang/hapus/{id} — HANYA ADMIN
    public function hapus(int $id = 0): void
    {
        // -----------------------------------------------------------
        // [ROLE VALIDATION — ADMIN ONLY]
        // Staff tidak boleh menghapus data master barang.
        // requireAdmin() akan redirect ke 403 jika bukan admin.
        // -----------------------------------------------------------
        $this->requireAdmin();

        if (!$id) {
            $this->redirect('barang');
        }

        $this->barangModel->delete($id);
        $this->setFlash('success', 'Barang berhasil dihapus.');
        $this->redirect('barang');
    }
}
