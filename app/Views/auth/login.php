<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($pageTitle ?? 'Masuk Portal SSO — SMKN 1 Masbagik') ?></title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/sim-theme.css') ?>">
</head>
<body style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;background:#f4f6f9;background-image:radial-gradient(#cbd5e1 0.8px,transparent 0.8px);background-size:24px 24px">

<!-- Branded School-Logo Loader on Login Submit -->
<div class="sim-logo-loader" id="simLogoLoader" role="status" aria-live="polite">
  <div class="sim-loader-box">
    <div class="sim-loader-emblem">
      <svg class="sim-loader-ring" viewBox="0 0 100 100" aria-hidden="true">
        <circle class="sim-loader-ring-track" cx="50" cy="50" r="45"></circle>
        <circle class="sim-loader-ring-arc" cx="50" cy="50" r="45"></circle>
        <circle class="sim-loader-ring-gold" cx="50" cy="50" r="45"></circle>
      </svg>
      <img src="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>" alt="Logo SMKN 1 Masbagik" class="sim-loader-logo-img">
    </div>
    <div class="sim-loader-school">SMK Negeri 1 Masbagik</div>
    <div class="sim-loader-text" id="simLoaderText">Memverifikasi Sesi SSO...</div>
    <div class="sim-loader-bar"><div class="sim-loader-bar-fill"></div></div>
  </div>
</div>

<div class="container" style="max-width:960px">
  <div class="row g-4 align-items-stretch">
    <div class="col-lg-6">
      <div class="sim-card h-100 p-4 p-md-5 d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex align-items-center gap-3 mb-4">
            <img src="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>" alt="SMKN 1 Masbagik" style="width:52px;height:52px;object-fit:contain;background:#f8fafc;padding:6px;border-radius:14px;border:1px solid #cbd5e1">
            <div>
              <div class="fw-bold fs-5" style="letter-spacing:-0.02em">SMK Negeri 1 Masbagik</div>
              <div class="text-muted small">Portal Layanan Digital Terpadu &amp; SPMI</div>
            </div>
          </div>

          <h2 class="fw-bold mb-2" style="font-size:1.3rem;letter-spacing:-0.02em">Masuk Akun Single Sign-On</h2>
          <p class="text-muted small mb-4">Satu akun untuk seluruh layanan sekolah — setelah masuk, pilih aplikasi sesuai tugas Anda (SIAKAD, E-Presensi, E-BK, Perpustakaan, Sarpras, atau SPMI).</p>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 px-3 small rounded-3 border-0" style="background:#fff1f2;color:#be123c">
              <i class="bi bi-exclamation-circle me-1"></i><?= esc((string) session()->getFlashdata('error')) ?>
            </div>
          <?php endif; ?>
          <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 px-3 small rounded-3 border-0" style="background:#ecfdf5;color:#047857">
              <i class="bi bi-check-circle me-1"></i><?= esc((string) session()->getFlashdata('success')) ?>
            </div>
          <?php endif; ?>

          <form action="<?= site_url('login') ?>" method="post" id="loginForm">
            <?= csrf_field() ?>
            <div class="mb-3">
              <label class="form-label" for="username">Username SSO</label>
              <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-person text-muted"></i></span>
                <input type="text" class="form-control" id="username" name="username" value="<?= esc((string) old('username')) ?>" placeholder="Contoh: admin, walikelas, bk, kurikulum" required autofocus>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label" for="password">Kata Sandi</label>
              <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-key text-muted"></i></span>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
              </div>
            </div>
            <button type="submit" class="btn-sim btn-sim-primary btn-sim-lg w-100 mb-3">
              <i class="bi bi-box-arrow-in-right"></i> Masuk ke Portal Aplikasi
            </button>
          </form>
        </div>

        <div class="pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
          <span class="small text-muted">Orang tua ingin mengajukan izin/sakit anak?</span>
          <a href="<?= site_url('presensi/izin-ortu') ?>" class="btn-sim btn-soft-emerald btn-sim-sm">
            <i class="bi bi-envelope-paper-heart"></i> Portal Izin Publik
          </a>
        </div>
      </div>
    </div>

    <?php $showDemo = (ENVIRONMENT !== 'production') || filter_var(env('sim.demoMode', false), FILTER_VALIDATE_BOOLEAN); ?>
    <div class="col-lg-6">
      <div class="sim-card h-100 p-4 d-flex flex-column justify-content-between">
        <div>
          <?php if ($showDemo): ?>
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="sim-badge sim-badge-indigo"><i class="bi bi-person-badge"></i> Akun Uji Coba per Peran</span>
            </div>
            <p class="small text-muted mb-3">Pilih salah satu peran di bawah untuk langsung melihat portal aplikasi &amp; dashboard sesuai hak akses peran tersebut:</p>
            <div class="row g-2">
              <?php
              $demos = [
                  ['admin',      'Admin Operator',   'btn-soft-indigo',  'bi-shield-check'],
                  ['kurikulum',  'Waka Kurikulum',   'btn-soft-indigo',  'bi-mortarboard'],
                  ['walikelas',  'Wali Kelas XI TKJ','btn-soft-emerald', 'bi-person-check'],
                  ['guru_rpl',   'Guru Mapel RPL',   'btn-soft-emerald', 'bi-journal-text'],
                  ['guruwali',   'Guru Wali Lintas', 'btn-soft-slate',   'bi-people'],
                  ['piket',      'Petugas Piket',    'btn-soft-emerald', 'bi-qr-code-scan'],
                  ['kesiswaan',  'Waka Kesiswaan',   'btn-soft-amber',   'bi-clipboard-check'],
                  ['bk',         'Guru BK (Privat)', 'btn-soft-rose',    'bi-heart-pulse'],
                  ['sarpras',    'Sarpras Bengkel',  'btn-soft-amber',   'bi-tools'],
                  ['perpus',     'Perpustakaan',     'btn-soft-emerald', 'bi-book'],
                  ['kepsek',     'Kepala Sekolah',   'btn-soft-indigo',  'bi-award'],
                  ['asesor',     'Asesor Read-Only', 'btn-soft-slate',   'bi-eye'],
              ];
              foreach ($demos as [$u, $label, $cls, $ico]): ?>
                <div class="col-6">
                  <button type="button" class="btn-sim <?= $cls ?> btn-sim-sm w-100 justify-content-start" onclick="fillDemo('<?= $u ?>','<?= esc($label, 'js') ?>')">
                    <i class="bi <?= $ico ?>"></i> <?= esc($label) ?>
                  </button>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="d-flex align-items-center gap-2 mb-3">
              <span class="sim-badge sim-badge-emerald"><i class="bi bi-shield-lock-fill"></i> Akses Resmi Sekolah</span>
            </div>
            <h3 class="fw-bold fs-6 mb-2">Portal Single Sign-On SMKN 1 Masbagik</h3>
            <p class="small text-muted mb-3">Gunakan username dan kata sandi resmi dari Operator Sekolah. Tampilan aplikasi dan menu akan menyesuaikan jabatan serta rombel binaan Anda secara otomatis.</p>
          <?php endif; ?>
        </div>

        <div class="mt-4 p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0">
          <div class="fw-bold small mb-1"><i class="bi bi-building-check text-primary me-1"></i>Layanan Terpadu SMKN 1 Masbagik</div>
          <div class="text-muted" style="font-size:0.78rem">Satu kartu warga dan satu basis data terpadu untuk E-Presensi, Lapor Guru, E-BK, Sarpras Bengkel, Perpustakaan, SIAKAD, hingga SPMI BAN-PDM.</div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('loginForm')?.addEventListener('submit', function () {
  document.getElementById('simLogoLoader')?.classList.add('is-active');
});
<?php if ($showDemo): ?>
function fillDemo(user, label) {
  document.getElementById('username').value = user;
  document.getElementById('password').value = 'Sim12345!';
  const txt = document.getElementById('simLoaderText');
  if (txt) txt.textContent = 'Masuk sebagai ' + label + '...';
  document.getElementById('simLogoLoader')?.classList.add('is-active');
  setTimeout(function () { document.getElementById('loginForm').submit(); }, 340);
}
<?php endif; ?>
</script>
</body>
</html>
