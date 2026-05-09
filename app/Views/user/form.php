<?php require_once VIEWS_PATH . 'layouts/header.php'; ?>

<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card">
    <div class="card-header">
        <i class="bi bi-person-<?= $mode === 'tambah' ? 'plus' : 'gear' ?> me-2"></i>
        <?= $mode === 'tambah' ? 'Tambah Pengguna Baru' : 'Edit Data Pengguna' ?>
    </div>
    <div class="card-body p-4">
        <?php
        $action = $mode === 'tambah'
            ? BASE_URL . 'user/simpan'
            : BASE_URL . 'user/update/' . ($user['id'] ?? '');
        ?>
        <form action="<?= $action ?>" method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama_lengkap" required
                       value="<?= htmlspecialchars($user['nama_lengkap'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="username" required
                       value="<?= htmlspecialchars($user['username'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">
                    Password <?= $mode === 'edit' ? '<small class="text-muted fw-normal">(kosongkan jika tidak diubah)</small>' : '<span class="text-danger">*</span>' ?>
                </label>
                <input type="password" class="form-control" name="password"
                       <?= $mode === 'tambah' ? 'required' : '' ?>
                       placeholder="<?= $mode === 'edit' ? 'Isi untuk ganti password' : 'Password baru' ?>">
            </div>
            <div class="mb-4">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <select class="form-select" name="role" required>
                    <option value="staff" <?= ($user['role'] ?? '') === 'staff' ? 'selected' : '' ?>>Staff</option>
                    <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
                <div class="form-text">
                    <i class="bi bi-info-circle"></i>
                    Admin memiliki akses penuh. Staff hanya bisa transaksi stok.
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    <?= $mode === 'tambah' ? 'Buat Akun' : 'Simpan Perubahan' ?>
                </button>
                <a href="<?= BASE_URL ?>user" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<?php require_once VIEWS_PATH . 'layouts/footer.php'; ?>
