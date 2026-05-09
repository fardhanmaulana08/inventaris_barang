<?php require_once VIEWS_PATH . 'layouts/header.php'; ?>
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card">
    <div class="card-header"><i class="bi bi-truck me-2"></i><?= $mode === 'tambah' ? 'Tambah Supplier' : 'Edit Supplier' ?></div>
    <div class="card-body p-4">
        <form action="<?= $mode === 'tambah' ? BASE_URL.'supplier/simpan' : BASE_URL.'supplier/update/'.($item['id']??'') ?>" method="POST">
            <div class="mb-3"><label class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama" required value="<?= htmlspecialchars($item['nama'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label">Kontak</label>
                <input type="text" class="form-control" name="kontak" value="<?= htmlspecialchars($item['kontak'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($item['email'] ?? '') ?>"></div>
            <div class="mb-4"><label class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" rows="2"><?= htmlspecialchars($item['alamat'] ?? '') ?></textarea></div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                <a href="<?= BASE_URL ?>supplier" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div></div>
<?php require_once VIEWS_PATH . 'layouts/footer.php'; ?>
