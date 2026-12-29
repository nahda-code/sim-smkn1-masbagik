<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portal Izin Orang Tua — SMKN 1 Masbagik</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/sim-theme.css') ?>">
</head>
<body style="min-height:100vh;background:linear-gradient(180deg,#eef2ff 0%,#f8fafc 45%)">
<?php $showDemo = (ENVIRONMENT !== 'production') || filter_var(env('sim.demoMode', false), FILTER_VALIDATE_BOOLEAN); ?>
<div class="sim-mobile-shell">
  <div class="text-center mb-4">
    <img src="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>" alt="SMKN 1 Masbagik" style="width:54px;height:54px;object-fit:contain;background:#fff;padding:6px;border-radius:16px;border:1px solid #c7d2fe;box-shadow:0 4px 12px rgba(79,70,229,0.1)">
    <h1 class="fw-bold fs-5 mt-3 mb-1">Portal Izin / Sakit Orang Tua</h1>
    <div class="text-muted small">SMK Negeri 1 Masbagik • Tanpa Login • Terhubung Langsung ke Wali Kelas</div>
  </div>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert border-0 rounded-3 small mb-3" style="background:#fff1f2;color:#be123c"><i class="bi bi-exclamation-circle me-1"></i><?= esc((string) session()->getFlashdata('error')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert border-0 rounded-3 small mb-3" style="background:#ecfdf5;color:#047857"><i class="bi bi-check-circle me-1"></i><?= esc((string) session()->getFlashdata('success')) ?></div>
  <?php endif; ?>

  <!-- Step 1: Verifikasi NISN + Tanggal Lahir -->
  <div class="sim-card mb-3">
    <div class="sim-card-header">
      <h2 class="sim-card-title"><span class="sim-badge sim-badge-indigo">1</span> Verifikasi Identitas Anak</h2>
    </div>
    <div class="sim-card-body">
      <form action="<?= site_url('presensi/izin-ortu/verify') ?>" method="post">
        <?= csrf_field() ?>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label">NISN Siswa</label>
            <input type="text" name="nisn" class="form-control font-mono-code" value="<?= esc((string) old('nisn', $verified['nisn'] ?? '')) ?>" placeholder="0091000001" required>
          </div>
          <div class="col-6">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" class="form-control" value="<?= esc((string) old('tgl_lahir')) ?>" required>
          </div>
        </div>
        <button type="submit" class="btn-sim btn-soft-indigo w-100"><i class="bi bi-shield-check"></i> Cek &amp; Verifikasi Data Anak</button>
      </form>
      <?php if ($showDemo): ?>
        <div class="text-muted mt-2" style="font-size:0.75rem">Contoh uji coba: NISN <code>0091000001</code> • Tanggal lahir <code>2009-04-12</code> (Baiq Aulia Rahma).</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Step 2: Form Pengajuan -->
  <?php if (! empty($verified)): ?>
    <div class="sim-card">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><span class="sim-badge sim-badge-emerald">2</span> Formulir Pengajuan Izin / Sakit</h2>
      </div>
      <div class="sim-card-body">
        <div class="p-3 rounded-3 mb-3 d-flex align-items-center gap-3" style="background:#ecfdf5;border:1px solid #a7f3d0">
          <i class="bi bi-person-check-fill text-success fs-4"></i>
          <div>
            <div class="fw-bold text-success"><?= esc($verified['nama']) ?></div>
            <div class="small text-muted">Kelas <?= esc($verified['nama_rombel'] ?? '-') ?> • NIS <?= esc($verified['nis']) ?></div>
          </div>
        </div>

        <form action="<?= site_url('presensi/izin-ortu/submit') ?>" method="post" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label d-block">Jenis Keterangan</label>
            <div class="d-flex gap-2">
              <label class="btn-sim btn-soft-amber flex-fill"><input type="radio" name="jenis" value="Sakit" checked> Sakit</label>
              <label class="btn-sim btn-soft-indigo flex-fill"><input type="radio" name="jenis" value="Izin"> Izin Keluarga</label>
            </div>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6"><label class="form-label">Dari Tanggal</label><input type="date" name="tanggal_mulai" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
            <div class="col-6"><label class="form-label">Sampai Tanggal</label><input type="date" name="tanggal_selesai" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6"><label class="form-label">Nama Orang Tua</label><input type="text" name="nama_pengaju" class="form-control" value="<?= esc($verified['nama_ortu'] ?? '') ?>" required></div>
            <div class="col-6"><label class="form-label">No. WA Aktif</label><input type="text" name="no_wa_pengaju" class="form-control font-mono-code" value="<?= esc($verified['no_wa_ortu'] ?? '') ?>" required></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Keterangan / Alasan</label>
            <textarea name="alasan" rows="3" class="form-control" placeholder="Tuliskan kondisi/alasan izin anak Anda..." required></textarea>
          </div>
          <div class="mb-4">
            <label class="form-label">Unggah Foto Surat Izin / Surat Dokter (Kamera/Galeri)</label>
            <input type="file" name="file_surat" accept="image/*,.pdf" capture="environment" class="form-control">
          </div>
          <button type="submit" class="btn-sim btn-sim-emerald btn-sim-lg w-100"><i class="bi bi-send-fill"></i> Kirim Pengajuan ke Wali Kelas</button>
        </form>
      </div>
    </div>
  <?php endif; ?>

  <div class="text-center mt-4">
    <a href="<?= site_url('login') ?>" class="btn-sim btn-sim-outline btn-sim-sm"><i class="bi bi-arrow-left"></i> Kembali ke Portal Login SSO</a>
  </div>
</div>
</body>
</html>
