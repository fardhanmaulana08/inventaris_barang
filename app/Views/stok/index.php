<?php require_once VIEWS_PATH . 'layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div></div>
    <a href="<?= BASE_URL ?>stok/tambah" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi
    </a>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-arrow-left-right me-2"></i>Riwayat Transaksi Stok</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Oleh</th>
                        <th>Keterangan</th>
                        <!-- Kolom Aksi Hapus hanya muncul untuk Admin -->
                        <?php if ($isAdmin): ?><th>Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayat)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-5">Belum ada data transaksi</td></tr>
                    <?php else: ?>
                    <?php foreach ($riwayat as $i => $r): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td style="font-size:.8rem;white-space:nowrap">
                            <?= date('d M Y', strtotime($r['tanggal'])) ?><br>
                            <span class="text-muted"><?= date('H:i', strtotime($r['tanggal'])) ?></span>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($r['nama_barang']) ?></strong><br>
                            <span class="mono"><?= htmlspecialchars($r['kode_barang']) ?></span>
                        </td>
                        <td>
                            <span style="padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:700;
                                background:<?= $r['tipe'] === 'masuk' ? '#d1fae5' : '#fef2f2' ?>;
                                color:<?= $r['tipe'] === 'masuk' ? '#065f46' : '#991b1b' ?>">
                                <?= $r['tipe'] === 'masuk' ? '↑ Masuk' : '↓ Keluar' ?>
                            </span>
                        </td>
                        <td style="font-weight:700;font-size:1.05rem;
                            color:<?= $r['tipe'] === 'masuk' ? '#16a34a' : '#dc2626' ?>">
                            <?= $r['tipe'] === 'masuk' ? '+' : '-' ?><?= number_format($r['jumlah']) ?>
                        </td>
                        <td>
                            <span style="font-size:.82rem"><?= htmlspecialchars($r['nama_user']) ?></span><br>
                            <span class="role-<?= $r['role_user'] ?>"><?= ucfirst($r['role_user']) ?></span>
                        </td>
                        <td style="font-size:.82rem;color:#64748b;max-width:150px">
                            <?= htmlspecialchars($r['keterangan'] ?? '-') ?>
                        </td>
                        <!-- [ROLE VALIDATION VIEW] Tombol hapus riwayat hanya tampil untuk Admin -->
                        <?php if ($isAdmin): ?>
                        <td>
                            <a href="<?= BASE_URL ?>stok/hapus/<?= $r['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               data-confirm="Hapus riwayat transaksi ini?">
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
</div>

<?php require_once VIEWS_PATH . 'layouts/footer.php'; ?>
