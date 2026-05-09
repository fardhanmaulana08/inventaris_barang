<?php require_once VIEWS_PATH . 'layouts/header.php'; ?>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-people me-2"></i>Kelola Pengguna</span>
        <a href="<?= BASE_URL ?>user/tambah" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i> Tambah User
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($userList)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada pengguna</td></tr>
                <?php else: ?>
                <?php foreach ($userList as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="user-avatar" style="width:30px;height:30px;font-size:.8rem">
                                <?= strtoupper(substr($u['nama_lengkap'], 0, 1)) ?>
                            </div>
                            <?= htmlspecialchars($u['nama_lengkap']) ?>
                            <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                <span class="badge bg-secondary" style="font-size:.65rem">Anda</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><span class="mono"><?= htmlspecialchars($u['username']) ?></span></td>
                    <td><span class="role-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                    <td style="font-size:.82rem;color:#64748b"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>user/edit/<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <a href="<?= BASE_URL ?>user/hapus/<?= $u['id'] ?>"
                           class="btn btn-sm btn-outline-danger"
                           data-confirm="Hapus pengguna '<?= htmlspecialchars($u['username']) ?>'?">
                            <i class="bi bi-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once VIEWS_PATH . 'layouts/footer.php'; ?>
