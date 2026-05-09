<?php require_once VIEWS_PATH . 'layouts/header.php'; ?>
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-tags me-2"></i>Kelola Kategori</span>
        <a href="<?= BASE_URL ?>kategori/tambah" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>#</th><th>Nama Kategori</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php if (empty($list)): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori</td></tr>
                <?php else: foreach ($list as $i => $item): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= htmlspecialchars($item['nama']) ?></strong></td>
                    <td style="color:#64748b;font-size:.875rem"><?= htmlspecialchars($item['deskripsi'] ?? '-') ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>kategori/edit/<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                        <a href="<?= BASE_URL ?>kategori/hapus/<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger" data-confirm="Hapus kategori ini?"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once VIEWS_PATH . 'layouts/footer.php'; ?>
