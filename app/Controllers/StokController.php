<?php
// ============================================================
// FILE: app/Controllers/StokController.php
// Menangani transaksi stok masuk dan keluar
// Accessible oleh Admin dan Staff
// ============================================================

namespace Controllers;

use Core\Controller;
use Models\BarangModel;
use Models\RiwayatStokModel;

class StokController extends Controller
{
    private BarangModel      $barangModel;
    private RiwayatStokModel $riwayatModel;

    public function __construct()
    {
        parent::__construct();
        $this->barangModel  = new BarangModel();
        $this->riwayatModel = new RiwayatStokModel();
    }

    // GET /stok — Daftar riwayat transaksi
    public function index(): void
    {
        $this->requireLogin();

        $riwayat = $this->riwayatModel->getAllWithRelations(200);

        $this->view('stok.index', [
            'title'       => 'Riwayat Stok',
            'currentUser' => $this->getCurrentUser(),
            'isAdmin'     => $this->isAdmin(),
            'riwayat'     => $riwayat,
        ]);
    }

    // GET /stok/tambah
    public function tambah(): void
    {
        $this->requireLogin(); // Admin dan Staff boleh akses

        $barangList = $this->barangModel->getAllWithRelations();

        $this->view('stok.form', [
            'title'       => 'Tambah Transaksi Stok',
            'currentUser' => $this->getCurrentUser(),
            'isAdmin'     => $this->isAdmin(),
            'barangList'  => $barangList,
            'tipeAktif'   => 'masuk',
        ]);
    }

    // POST /stok/simpan
    public function simpan(): void
    {
        // [ROLE VALIDATION] Semua user yang login boleh input transaksi
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('stok');
        }

        $id_barang  = (int)$this->post('id_barang');
        $tipe       = $this->post('tipe');       // 'masuk' atau 'keluar'
        $jumlah     = (int)$this->post('jumlah');
        $keterangan = $this->post('keterangan');

        // --- Validasi Input ---
        if (!$id_barang || !in_array($tipe, ['masuk', 'keluar']) || $jumlah <= 0) {
            $this->setFlash('danger', 'Data tidak valid. Periksa kembali form.');
            $this->redirect('stok/tambah');
        }

        // Ambil data barang dari DB
        $barang = $this->barangModel->getById($id_barang);
        if (!$barang) {
            $this->setFlash('danger', 'Barang tidak ditemukan.');
            $this->redirect('stok/tambah');
        }

        // -----------------------------------------------------------
        // [VALIDASI STOK KELUAR]
        // Cek kecukupan stok sebelum memproses transaksi keluar.
        // Ini mencegah stok menjadi negatif.
        // -----------------------------------------------------------
        if ($tipe === 'keluar' && $barang['stok'] < $jumlah) {
            $this->setFlash(
                'danger',
                "Stok tidak cukup! Stok tersedia: <strong>{$barang['stok']}</strong> unit, "
                . "jumlah yang diminta: <strong>{$jumlah}</strong> unit."
            );
            $this->redirect('stok/tambah');
        }

        // --- Proses Transaksi ---
        $berhasil = $this->barangModel->updateStok($id_barang, $tipe, $jumlah);

        if (!$berhasil) {
            $this->setFlash('danger', 'Gagal memperbarui stok. Coba lagi.');
            $this->redirect('stok/tambah');
        }

        // Catat ke riwayat stok
        $this->riwayatModel->create([
            'id_barang'  => $id_barang,
            'id_user'    => $_SESSION['user_id'],
            'tipe'       => $tipe,
            'jumlah'     => $jumlah,
            'keterangan' => $keterangan,
        ]);

        $aksi = $tipe === 'masuk' ? 'masuk' : 'keluar';
        $this->setFlash('success', "Stok {$aksi} berhasil dicatat. {$jumlah} unit {$barang['nama']}.");
        $this->redirect('stok');
    }

    // GET /stok/hapus/{id} — HANYA ADMIN
    public function hapus(int $id = 0): void
    {
        // -----------------------------------------------------------
        // [ROLE VALIDATION — ADMIN ONLY]
        // Hapus riwayat hanya diperbolehkan untuk Admin.
        // Staff akan diarahkan ke halaman 403 jika mencoba akses ini.
        // -----------------------------------------------------------
        $this->requireAdmin();

        if (!$id) {
            $this->redirect('stok');
        }

        $this->riwayatModel->delete($id);
        $this->setFlash('success', 'Riwayat stok berhasil dihapus.');
        $this->redirect('stok');
    }
}
