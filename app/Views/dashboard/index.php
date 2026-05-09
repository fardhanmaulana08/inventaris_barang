<?php require_once VIEWS_PATH . 'layouts/header.php'; ?>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#eff6ff">
                    <i class="bi bi-box2" style="color:#1a56db"></i>
                </div>
                <span class="text-muted" style="font-size:.75rem">Total Barang</span>
            </div>
            <div class="stat-value"><?= number_format($statsBarang['total_barang'] ?? 0) ?></div>
            <div class="stat-label">jenis barang</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#f0fdf4">
                    <i class="bi bi-archive" style="color:#16a34a"></i>
                </div>
                <span class="text-muted" style="font-size:.75rem">Total Stok</span>
            </div>
            <div class="stat-value"><?= number_format($statsBarang['total_stok'] ?? 0) ?></div>
            <div class="stat-label">unit tersedia</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#fff7ed">
                    <i class="bi bi-cash-coin" style="color:#ea580c"></i>
                </div>
                <span class="text-muted" style="font-size:.75rem">Nilai Inventaris</span>
            </div>
            <div class="stat-value" style="font-size:1.2rem">
                Rp <?= number_format($statsBarang['total_nilai'] ?? 0, 0, ',', '.') ?>
            </div>
            <div class="stat-label">estimasi nilai</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:#fdf4ff">
                    <i class="bi bi-people" style="color:#9333ea"></i>
                </div>
                <span class="text-muted" style="font-size:.75rem">Pengguna</span>
            </div>
            <div class="stat-value"><?= $totalUser ?></div>
            <div class="stat-label">total pengguna aktif</div>
        </div>
    </div>
</div>

<!-- HARI INI ROW -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <div class="mb-1" style="font-size:2rem;font-weight:800;color:#16a34a">
                    +<?= number_format($statHariIni['total_masuk'] ?? 0) ?>
                </div>
                <div class="stat-label">Stok Masuk Hari Ini</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <div class="mb-1" style="font-size:2rem;font-weight:800;color:#dc2626">
                    -<?= number_format($statHariIni['total_keluar'] ?? 0) ?>
                </div>
                <div class="stat-label">Stok Keluar Hari Ini</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <div class="mb-1" style="font-size:2rem;font-weight:800;color:#1a56db">
                    <?= number_format($statHariIni['total_transaksi'] ?? 0) ?>
                </div>
                <div class="stat-label">Total Transaksi Hari Ini</div>
            </div>
        </div>
    </div>
</div>

<!-- STOK RENDAH ALERT + RIWAYAT TERBARU -->
<div class="row g-4">
    <!-- NOTIFIKASI STOK RENDAH -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-exclamation-triangle text-danger me-2"></i>Stok Rendah</span>
                <?php if (count($stokRendah) > 0): ?>
                    <span class="badge bg-danger"><?= count($stokRendah) ?> Item</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php if (empty($stokRendah)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-check-circle" style="font-size:2rem;color:#16a34a"></i>
                        <p class="mt-2 mb-0">Semua stok dalam kondisi aman</p>
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($stokRendah as $item): ?>
                        <li class="list-group-item d-flex align-items-center justify-content-between px-4 py-3">
                            <div>
                                <div style="font-weight:600;font-size:.875rem"><?= htmlspecialchars($item['nama']) ?></div>
                                <div style="font-size:.75rem;color:#64748b">
                                    <span class="mono"><?= htmlspecialchars($item['kode_barang']) ?></span>
                                    · <?= htmlspecialchars($item['nama_kategori'] ?? '-') ?>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge-stok-rendah">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    <?= $item['stok'] ?> unit
                                </span>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <?php if (!empty($stokRendah)): ?>
            <div class="card-footer bg-transparent text-center py-2">
                <a href="<?= BASE_URL ?>stok/tambah" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Input Stok Masuk
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- RIWAYAT TERBARU -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-clock-history me-2"></i>Transaksi Terbaru</span>
                <a href="<?= BASE_URL ?>stok" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>User</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($riwayatBaru)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
                            <?php else: ?>
                            <?php foreach ($riwayatBaru as $r): ?>
                            <tr>
                                <td>
                                    <div style="font-weight:600"><?= htmlspecialchars($r['nama_barang']) ?></div>
                                    <div class="mono" style="font-size:.75rem;color:#64748b"><?= htmlspecialchars($r['kode_barang']) ?></div>
                                </td>
                                <td>
                                    <span class="badge-masuk <?= $r['tipe'] === 'keluar' ? 'badge-keluar' : '' ?>"
                                          style="padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:700">
                                        <?= $r['tipe'] === 'masuk' ? '↑ Masuk' : '↓ Keluar' ?>
                                    </span>
                                </td>
                                <td style="font-weight:700;color:<?= $r['tipe'] === 'masuk' ? '#16a34a' : '#dc2626' ?>">
                                    <?= $r['tipe'] === 'masuk' ? '+' : '-' ?><?= $r['jumlah'] ?>
                                </td>
                                <td style="font-size:.8rem"><?= htmlspecialchars($r['nama_user']) ?></td>
                                <td style="font-size:.78rem;color:#64748b">
                                    <?= date('d/m H:i', strtotime($r['tanggal'])) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once VIEWS_PATH . 'layouts/footer.php'; ?>
