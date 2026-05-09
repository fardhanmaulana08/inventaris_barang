<?php require_once VIEWS_PATH . 'layouts/header.php'; ?>
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card">
    <div class="card-header"><i class="bi bi-tags me-2"></i><?= $mode === 'tambah' ? 'Tambah Kategori' : 'Edit Kategori' ?></div>
    <div class="card-body p-4">
        <form action="<?= $mode === 'tambah' ? BASE_URL.'kategori/simpan' : BASE_URL.'kategori/update/'.($item['id']??'') ?>" method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama" required value="<?= htmlspecialchars($item['nama'] ?? '') ?>">
            </div>
            <div class="mb-4">
                <label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="3"><?= htmlspecialchars($item['deskripsi'] ?? '') ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                <a href="<?= BASE_URL ?>kategori" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div></div>
<?php require_once VIEWS_PATH . 'layouts/footer.php'; ?>
