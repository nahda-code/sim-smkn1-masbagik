<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak — SPMI SMKN 1 Masbagik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="card shadow-sm p-4 text-center" style="max-width:460px;">
        <h1 class="display-5 fw-bold text-danger">403</h1>
        <h2 class="h5 fw-bold mb-2">Akses Ditolak</h2>
        <p class="text-muted small mb-4"><?= esc($message ?? 'Anda tidak memiliki hak akses ke halaman atau tindakan ini.') ?></p>
        <a href="<?= site_url('dashboard') ?>" class="btn btn-primary btn-sm">Kembali ke Dashboard</a>
    </div>
</body>
</html>
