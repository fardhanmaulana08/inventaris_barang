<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        /* Animated background */
        body::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(26,86,219,.25) 0%, transparent 70%);
            top: -100px; left: -100px;
            border-radius: 50%;
            animation: pulse 6s ease-in-out infinite alternate;
        }
        body::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(124,58,237,.2) 0%, transparent 70%);
            bottom: -50px; right: -50px;
            border-radius: 50%;
            animation: pulse 8s ease-in-out infinite alternate-reverse;
        }
        @keyframes pulse { from { transform: scale(1); } to { transform: scale(1.15); } }

        .login-card {
            background: rgba(255,255,255,.97);
            border-radius: 20px;
            padding: 44px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,.4);
            position: relative;
            z-index: 10;
        }
        .brand-logo {
            width: 52px; height: 52px;
            background: #1a56db;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
        }
        h1 { font-size: 1.6rem; font-weight: 800; color: #0f172a; }
        .subtitle { color: #64748b; font-size: .875rem; }
        .form-label { font-weight: 600; font-size: .85rem; color: #334155; }
        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: .9rem;
            transition: all .2s;
        }
        .form-control:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26,86,219,.12);
        }
        .input-group-text {
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            border-right: none;
            border-radius: 10px 0 0 10px;
            color: #64748b;
        }
        .input-group .form-control { border-left: none; border-radius: 0 10px 10px 0; }
        .btn-login {
            background: #1a56db;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: .95rem;
            font-weight: 700;
            letter-spacing: .3px;
            transition: all .2s;
            width: 100%;
        }
        .btn-login:hover { background: #1344b0; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(26,86,219,.3); }
        .alert { border-radius: 10px; border: none; font-size: .875rem; }
        .demo-info { background: #f0f9ff; border-radius: 10px; padding: 12px 14px; font-size: .8rem; color: #0369a1; }
        .demo-info code { background: #e0f2fe; color: #0369a1; padding: 1px 5px; border-radius: 4px; font-family: monospace; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="brand-logo">
                <i class="bi bi-box-seam text-white fs-4"></i>
            </div>
            <h1><?= APP_NAME ?></h1>
            <p class="subtitle mt-1">Sistem Manajemen Inventaris Warehouse</p>
        </div>

        <?php if (isset($_SESSION['flash'])): ?>
            <?php $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>auth/proses" method="POST">
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="username" name="username"
                           placeholder="Masukkan username" required autocomplete="username">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Masukkan password" required autocomplete="current-password">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-login">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <div class="demo-info mt-4">
            <strong>Akun Demo:</strong><br>
            Admin: <code>admin</code> / <code>admin123</code><br>
            Staff: <code>staff1</code> / <code>staff1</code>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
