<?php require_once VIEWS_PATH . 'layouts/header.php'; ?>

<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header"><i class="bi bi-arrow-left-right me-2"></i>Input Transaksi Stok</div>
    <div class="card-body p-4">
        <form action="<?= BASE_URL ?>stok/simpan" method="POST">

            <!-- Pilih Tipe Transaksi -->
            <div class="mb-4">
                <label class="form-label">Tipe Transaksi <span class="text-danger">*</span></label>
                <div class="d-flex gap-3">
                    <label class="flex-1" style="flex:1;cursor:pointer">
                        <input type="radio" name="tipe" value="masuk" class="d-none tipe-radio" checked>
                        <div class="tipe-card tipe-card-masuk">
                            <i class="bi bi-arrow-down-circle fs-4 mb-1"></i>
                            <div style="font-weight:700">Stok Masuk</div>
                            <div style="font-size:.78rem;opacity:.8">Barang diterima/ditambahkan</div>
                        </div>
                    </label>
                    <label class="flex-1" style="flex:1;cursor:pointer">
                        <input type="radio" name="tipe" value="keluar" class="d-none tipe-radio">
                        <div class="tipe-card tipe-card-keluar">
                            <i class="bi bi-arrow-up-circle fs-4 mb-1"></i>
                            <div style="font-weight:700">Stok Keluar</div>
                            <div style="font-size:.78rem;opacity:.8">Barang dikeluarkan/digunakan</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Pilih Barang -->
            <div class="mb-3">
                <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                <select class="form-select" name="id_barang" id="selectBarang" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php foreach ($barangList as $b): ?>
                    <option value="<?= $b['id'] ?>"
                            data-stok="<?= $b['stok'] ?>"
                            data-nama="<?= htmlspecialchars($b['nama']) ?>">
                        <?= htmlspecialchars($b['nama']) ?>
                        (<?= htmlspecialchars($b['kode_barang']) ?>) — Stok: <?= $b['stok'] ?> unit
                    </option>
                    <?php endforeach; ?>
                </select>
                <!-- Info stok tersedia -->
                <div id="stokInfo" class="mt-2 d-none">
                    <small>Stok tersedia: <strong id="stokAvailable" style="color:#16a34a"></strong> unit</small>
                </div>
            </div>

            <!-- Jumlah -->
            <div class="mb-3">
                <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="jumlah" id="inputJumlah"
                       min="1" required placeholder="Masukkan jumlah unit">
            </div>

            <!-- Keterangan -->
            <div class="mb-4">
                <label class="form-label">Keterangan</label>
                <textarea class="form-control" name="keterangan" rows="2"
                          placeholder="Contoh: Pembelian dari supplier, pengiriman ke divisi X..."></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Simpan Transaksi
                </button>
                <a href="<?= BASE_URL ?>stok" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<style>
.tipe-card {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px;
    text-align: center;
    transition: all .2s;
    background: #f8fafc;
}
.tipe-radio:checked + .tipe-card-masuk {
    border-color: #16a34a;
    background: #f0fdf4;
    color: #16a34a;
}
.tipe-radio:checked + .tipe-card-keluar {
    border-color: #dc2626;
    background: #fef2f2;
    color: #dc2626;
}
.tipe-card:hover { border-color: #94a3b8; }
</style>

<script>
    // Update info stok saat barang dipilih
    const selectBarang = document.getElementById('selectBarang');
    const stokInfo     = document.getElementById('stokInfo');
    const stokAvailable = document.getElementById('stokAvailable');

    selectBarang.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        const stok = opt.dataset.stok;
        if (stok !== undefined && this.value) {
            stokInfo.classList.remove('d-none');
            stokAvailable.textContent = stok;
            stokAvailable.style.color = parseInt(stok) < <?= STOK_MINIMUM ?> ? '#dc2626' : '#16a34a';
        } else {
            stokInfo.classList.add('d-none');
        }
    });
</script>

<?php require_once VIEWS_PATH . 'layouts/footer.php'; ?>
