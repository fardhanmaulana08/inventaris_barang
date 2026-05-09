<?php require_once VIEWS_PATH . 'layouts/header.php'; ?>

<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
    <div class="card-header">
        <i class="bi bi-<?= $mode === 'tambah' ? 'plus-circle' : 'pencil-square' ?> me-2"></i>
        <?= $mode === 'tambah' ? 'Tambah Barang Baru' : 'Edit Data Barang' ?>
    </div>
    <div class="card-body p-4">
        <?php
        $action = $mode === 'tambah'
            ? BASE_URL . 'barang/simpan'
            : BASE_URL . 'barang/update/' . ($barang['id'] ?? '');
        ?>
        <form action="<?= $action ?>" method="POST">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama" required
                           value="<?= htmlspecialchars($barang['nama'] ?? '') ?>"
                           placeholder="Contoh: Laptop Dell Inspiron">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kode Barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="kode_barang" required
                           value="<?= htmlspecialchars($barang['kode_barang'] ?? '') ?>"
                           placeholder="ELK-001" style="text-transform:uppercase">
                </div>
                <?php if ($mode === 'tambah'): ?>
                <div class="col-md-4">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" class="form-control" name="stok" min="0" value="0">
                </div>
                <?php endif; ?>
                <div class="col-md-<?= $mode === 'tambah' ? '4' : '6' ?>">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" class="form-control" name="harga" min="0" step="100"
                           value="<?= $barang['harga'] ?? 0 ?>">
                </div>
                <div class="col-md-<?= $mode === 'tambah' ? '4' : '6' ?>">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" name="id_kategori">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= $k['id'] ?>"
                            <?= ($barang['id_kategori'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($k['nama']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Supplier</label>
                    <select class="form-select" name="id_supplier">
                        <option value="">-- Pilih Supplier --</option>
                        <?php foreach ($supplierList as $s): ?>
                        <option value="<?= $s['id'] ?>"
                            <?= ($barang['id_supplier'] ?? '') == $s['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['nama']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    <?= $mode === 'tambah' ? 'Simpan Barang' : 'Perbarui Data' ?>
                </button>
                <a href="<?= BASE_URL ?>barang" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<?php require_once VIEWS_PATH . 'layouts/footer.php'; ?>
