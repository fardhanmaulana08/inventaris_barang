<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? APP_NAME) ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 260px;
            --primary: #1a56db;
            --primary-dark: #1344b0;
            --primary-light: #e8f0fe;
            --accent: #f59e0b;
            --danger: #ef4444;
            --success: #10b981;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-active: #1a56db;
            --body-bg: #f1f5f9;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--body-bg);
            color: var(--text-main);
            margin: 0;
        }

        /* ===== SIDEBAR ===== */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform .3s ease;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 24px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-brand .brand-name {
            font-size: 1.3rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
        }
        .sidebar-brand .brand-sub {
            font-size: .7rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 2px;
        }
        .brand-icon {
            width: 36px; height: 36px;
            background: var(--primary);
            border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
            margin-right: 10px;
        }

        .sidebar-section {
            padding: 20px 12px 8px;
        }
        .sidebar-section-label {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #475569;
            padding: 0 8px;
            margin-bottom: 6px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            transition: all .18s;
            margin-bottom: 2px;
            position: relative;
        }
        .sidebar-nav a:hover {
            background: rgba(255,255,255,.06);
            color: #fff;
        }
        .sidebar-nav a.active {
            background: var(--primary);
            color: #fff;
        }
        .sidebar-nav a .nav-icon {
            width: 20px; text-align: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .sidebar-nav a .badge-count {
            margin-left: auto;
            font-size: .65rem;
            background: var(--danger);
            color: #fff;
            padding: 2px 6px;
            border-radius: 20px;
            font-weight: 700;
        }

        /* User card at bottom */
        .sidebar-user {
            margin-top: auto;
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: .9rem;
            flex-shrink: 0;
        }
        .user-name { font-size: .8rem; font-weight: 600; color: #e2e8f0; line-height: 1.2; }
        .user-role {
            font-size: .68rem;
            color: #64748b;
            text-transform: capitalize;
        }
        .btn-logout {
            margin-left: auto;
            color: #64748b;
            text-decoration: none;
            font-size: 1.1rem;
            transition: color .2s;
        }
        .btn-logout:hover { color: var(--danger); }

        /* ===== MAIN CONTENT ===== */
        #main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-main);
            flex: 1;
        }

        /* Page content */
        .page-content { padding: 28px; flex: 1; }

        /* ===== CARDS ===== */
        .card {
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border);
            padding: 16px 20px;
            font-weight: 700;
        }
        .stat-card {
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            background: var(--card-bg);
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }
        .stat-value { font-size: 1.6rem; font-weight: 800; color: var(--text-main); }
        .stat-label { font-size: .8rem; color: var(--text-muted); font-weight: 500; }

        /* ===== BADGES ===== */
        .badge-stok-rendah {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            font-size: .7rem;
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: 600;
        }
        .badge-masuk  { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .badge-keluar { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* ===== TABLES ===== */
        .table thead th {
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--text-muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            padding: 12px 16px;
        }
        .table td { padding: 12px 16px; vertical-align: middle; font-size: .875rem; }
        .table tbody tr:hover { background: #f8fafc; }

        /* ===== FORMS ===== */
        .form-label { font-weight: 600; font-size: .85rem; color: var(--text-main); }
        .form-control, .form-select {
            border-color: var(--border);
            border-radius: 8px;
            font-size: .875rem;
            padding: 9px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26,86,219,.12);
        }

        /* ===== BUTTONS ===== */
        .btn { font-weight: 600; font-size: .85rem; border-radius: 8px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-sm { padding: 4px 10px; font-size: .78rem; }

        /* ===== ALERT ===== */
        .alert { border-radius: 10px; border: none; font-size: .875rem; }

        /* ===== ROLE BADGE ===== */
        .role-admin { background: #ede9fe; color: #5b21b6; padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 700; }
        .role-staff { background: #e0f2fe; color: #0369a1; padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 700; }

        /* Stok rendah row highlight */
        .stok-rendah-row { background: #fff8f8 !important; }
        .stok-rendah-row td:first-child { border-left: 3px solid var(--danger); }

        /* Mobile responsive */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }

        /* Scrollbar styling */
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-track { background: transparent; }
        #sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }

        /* Animations */
        .fade-in { animation: fadeIn .3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

        code, .mono { font-family: 'JetBrains Mono', monospace; font-size: .82em; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center">
            <div class="brand-icon">
                <i class="bi bi-box-seam text-white" style="font-size:1.1rem"></i>
            </div>
            <div>
                <div class="brand-name"><?= APP_NAME ?></div>
                <div class="brand-sub">Warehouse System</div>
            </div>
        </div>
    </div>

    <?php
    // Tentukan URL aktif saat ini untuk highlight menu
    $currentUrl = $_GET['url'] ?? 'dashboard';
    $urlSegments = explode('/', $currentUrl);
    $activeController = $urlSegments[0] ?? 'dashboard';

    function isActive(string $check, string $active): string {
        return $check === $active ? 'active' : '';
    }

    // Hitung stok rendah untuk badge notifikasi
    // (Data ini idealnya di-cache, tapi untuk contoh ini query langsung)
    try {
        $db = \Core\Database::getInstance();
        $rowBadge = $db->fetchOne("SELECT COUNT(*) as c FROM barang WHERE stok < ?", [STOK_MINIMUM]);
        $badgeStokRendah = (int)($rowBadge['c'] ?? 0);
    } catch (\Exception $e) {
        $badgeStokRendah = 0;
    }
    ?>

    <div class="sidebar-section">
        <div class="sidebar-section-label">Utama</div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>dashboard" class="<?= isActive('dashboard', $activeController) ?>">
                <span class="nav-icon"><i class="bi bi-grid-1x2"></i></span>
                Dashboard
                <?php if ($badgeStokRendah > 0): ?>
                    <span class="badge-count"><?= $badgeStokRendah ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= BASE_URL ?>barang" class="<?= isActive('barang', $activeController) ?>">
                <span class="nav-icon"><i class="bi bi-box2"></i></span>
                Data Barang
            </a>
            <a href="<?= BASE_URL ?>stok" class="<?= isActive('stok', $activeController) ?>">
                <span class="nav-icon"><i class="bi bi-arrow-left-right"></i></span>
                Transaksi Stok
            </a>
        </nav>
    </div>

    <!-- ===================================================
         MENU DINAMIS: Hanya tampil jika user adalah Admin
         Cek $isAdmin yang dikirim dari Controller ke View
         Jika Staff, section ini tidak dirender sama sekali
         =================================================== -->
    <?php if (isset($isAdmin) && $isAdmin === true): ?>
    <div class="sidebar-section">
        <div class="sidebar-section-label">Master Data</div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>kategori" class="<?= isActive('kategori', $activeController) ?>">
                <span class="nav-icon"><i class="bi bi-tags"></i></span>
                Kategori
            </a>
            <a href="<?= BASE_URL ?>supplier" class="<?= isActive('supplier', $activeController) ?>">
                <span class="nav-icon"><i class="bi bi-truck"></i></span>
                Supplier
            </a>
        </nav>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-section-label">Administrasi</div>
        <nav class="sidebar-nav">
            <!-- Menu Kelola User: HANYA ADMIN -->
            <a href="<?= BASE_URL ?>user" class="<?= isActive('user', $activeController) ?>">
                <span class="nav-icon"><i class="bi bi-people"></i></span>
                Kelola Pengguna
            </a>
        </nav>
    </div>
    <?php endif; ?>
    <!-- ===== END MENU ADMIN ===== -->

    <div class="sidebar-user">
        <div class="user-avatar">
            <?= strtoupper(substr($currentUser['nama_lengkap'] ?? 'U', 0, 1)) ?>
        </div>
        <div>
            <div class="user-name"><?= htmlspecialchars($currentUser['nama_lengkap'] ?? '') ?></div>
            <div class="user-role">
                <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                    <span style="color:#a78bfa">● Admin</span>
                <?php else: ?>
                    <span style="color:#38bdf8">● Staff</span>
                <?php endif; ?>
            </div>
        </div>
        <a href="<?= BASE_URL ?>auth/logout" class="btn-logout" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>
</nav>
<!-- ===== END SIDEBAR ===== -->

<!-- ===== MAIN CONTENT ===== -->
<div id="main-content">
    <div class="topbar">
        <button class="btn btn-sm btn-light d-md-none" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <div class="topbar-title"><?= htmlspecialchars($title ?? '') ?></div>
        <a href="<?= BASE_URL ?>stok/tambah" class="btn btn-primary btn-sm d-none d-md-inline-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i> Transaksi Stok
        </a>
    </div>

    <div class="page-content fade-in">

    <!-- Flash Message -->
    <?php if (isset($_SESSION['flash'])): ?>
        <?php $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible d-flex align-items-center gap-2 mb-4" role="alert">
            <?php
            $icons = ['success' => 'check-circle-fill', 'danger' => 'exclamation-triangle-fill', 'warning' => 'exclamation-circle-fill', 'info' => 'info-circle-fill'];
            $icon = $icons[$flash['type']] ?? 'info-circle-fill';
            ?>
            <i class="bi bi-<?= $icon ?>"></i>
            <div><?= $flash['message'] ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
