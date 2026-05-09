<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .error-box { background: #fff; border-radius: 20px; padding: 48px; text-align: center; max-width: 440px; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .error-num { font-size: 5rem; font-weight: 800; color: #e2e8f0; line-height: 1; }
        h1 { font-size: 1.4rem; font-weight: 700; color: #1e293b; }
        p { color: #64748b; font-size: .9rem; }
    </style>
</head>
<body>
    <div class="error-box">
        <div class="error-num">404</div>
        <h1 class="mt-2">Halaman Tidak Ditemukan</h1>
        <p class="mb-4">Halaman yang Anda cari tidak ada atau telah dipindahkan.</p>
        <a href="<?= BASE_URL ?>dashboard" class="btn btn-primary"><i class="bi bi-house me-1"></i> Kembali ke Dashboard</a>
    </div>
</body>
</html>
