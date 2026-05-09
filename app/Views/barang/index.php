<?php require_once VIEWS_PATH . 'layouts/header.php'; ?>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-box2 me-2"></i>Daftar Barang</span>
        <!-- Tombol Tambah hanya muncul untuk Admin -->
        <?php if ($isAdmin): ?>
        <a href="<?= BASE_URL ?>barang/tambah" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
        </a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <?php if ($isAdmin): ?><th>Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($barangList)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-5">Belum ada data barang</td></tr>
                    <?php else: ?>
                    <?php foreach ($barangList as $i => $b): ?>
                    <tr class="<?= $b['stok'] < $threshold ? 'stok-rendah-row' : '' ?>">
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><span class="mono"><?= htmlspecialchars($b['kode_barang']) ?></span></td>
                        <td>
                            <strong><?= htmlspecialchars($b['nama']) ?></strong>
                            <?php if ($b['stok'] < $threshold): ?>
                                <span class="badge-stok-rendah ms-1">Stok Rendah</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($b['nama_kategori'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($b['nama_supplier'] ?? '-') ?></td>
                        <td>
                            <span style="font-weight:700;color:<?= $b['stok'] < $threshold ? '#dc2626' : '#16a34a' ?>">
                                <?= number_format($b['stok']) ?>
                            </span>
                            <span style="font-size:.78rem;color:#94a3b8"> unit</span>
                        </td>
                        <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                        <?php if ($isAdmin): ?>
                        <td>
                            <a href="<?= BASE_URL ?>barang/edit/<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= BASE_URL ?>barang/hapus/<?= $b['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               data-confirm="Hapus barang '<?= htmlspecialchars($b['nama']) ?>'? Seluruh riwayat stok terkait juga akan terhapus.">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (!$isAdmin): ?>
    <div class="card-footer bg-transparent">
        <small class="text-muted">
            <i class="bi bi-info-circle me-1"></i>
            Anda login sebagai Staff. Untuk menambah/mengedit barang, hubungi Admin.
        </small>
    </div>
    <?php endif; ?>
</div>

<?php require_once VIEWS_PATH . 'layouts/footer.php'; ?>
