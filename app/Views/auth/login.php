<!DOCTYPE html>
<html lang="id" class="theme-dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portal SSO Glossy — SMKN 1 Masbagik</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/sim-theme.css') ?>">
  <script>
    (function(){
      var t = localStorage.getItem('sim_glossy_theme') === 'light' ? 'light' : 'dark';
      document.documentElement.classList.toggle('theme-dark', t === 'dark');
      document.documentElement.classList.toggle('theme-light', t === 'light');
    })();
  </script>
</head>
<body>

<!-- Ambient Aurora Orbs -->
<div class="aurora-layer" aria-hidden="true">
  <div class="aurora-orb orb-1"></div>
  <div class="aurora-orb orb-2"></div>
  <div class="aurora-orb orb-3"></div>
  <div class="aurora-orb orb-4"></div>
</div>

<!-- Branded School-Logo Loading Overlay -->
<div class="sim-logo-loader is-active" id="simLogoLoader" role="status" aria-live="polite">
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
    <div class="sim-loader-text" id="simLoaderText">Menyiapkan Portal SSO Terpadu...</div>
    <div class="sim-loader-bar"><div class="sim-loader-bar-fill"></div></div>
  </div>
</div>

<!-- Floating Theme Toggle -->
<button type="button" onclick="SimTheme.toggle()" class="glass-pill sim-login-theme-btn" title="Ganti Tema Dark / Light Glossy">
  <span data-theme-icon><i class="bi bi-sun-fill" style="color:#FBBF24"></i></span>
  <span data-theme-label class="d-none d-sm-inline">Light Glossy</span>
</button>

<section class="sim-login-screen">
  <div class="sim-login-card glass-panel">
    <!-- Glossy Emblem SMKN 1 Masbagik -->
    <div class="d-flex flex-column align-items-center text-center mb-4">
      <div class="sim-squircle sim-login-emblem-sq sq-siakad">
        <img src="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>" alt="Logo SMKN 1 Masbagik">
      </div>
      <span class="glass-pill px-3 py-1 rounded-pill mb-2" style="font-size:0.68rem;font-weight:800;letter-spacing:0.08em;text-transform:uppercase">
        SMKN 1 Masbagik
      </span>
      <h1 class="fw-extrabold mb-1" style="font-size:1.5rem;letter-spacing:-0.02em">Portal SSO Terpadu</h1>
      <p class="small text-muted mb-0">Satu Akun untuk Seluruh Layanan Sekolah &amp; SPMI</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="p-3 rounded-3 mb-3 small fw-semibold" style="background:rgba(244,63,94,0.18);border:1px solid rgba(244,63,94,0.4);color:#FDA4AF">
        <i class="bi bi-exclamation-circle-fill me-1"></i> <?= esc((string) session()->getFlashdata('error')) ?>
      </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
      <div class="p-3 rounded-3 mb-3 small fw-semibold" style="background:rgba(16,185,129,0.18);border:1px solid rgba(16,185,129,0.4);color:#6EE7B7">
        <i class="bi bi-check-circle-fill me-1"></i> <?= esc((string) session()->getFlashdata('success')) ?>
      </div>
    <?php endif; ?>

    <form action="<?= site_url('login') ?>" method="post" id="loginForm" data-load-form="Memverifikasi akun SSO SMKN 1 Masbagik..." autocomplete="off">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" class="form-control" required autofocus
          value="<?= esc(old('username') ?? '') ?>" placeholder="Contoh: admin, kurikulum, bk, guru_rpl">
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="position-relative">
          <input type="password" id="password" name="password" class="form-control pe-5" required placeholder="••••••••">
          <button type="button" id="btnTogglePass" aria-label="Lihat Password"
            class="btn p-0 border-0 position-absolute top-50 end-0 translate-middle-y me-3 text-muted">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <div class="mb-3 pt-1">
        <div class="small text-muted mb-2" style="font-size:0.72rem">
          Isi cepat akun demo (sandi: <code class="font-mono-code">Sim12345!</code>):
        </div>
        <div class="sim-demo-pills">
          <?php foreach ([
            ['admin',      'Admin'],
            ['kurikulum',  'Waka Kurikulum'],
            ['guru_rpl',   'Guru Mapel'],
            ['walikelas',  'Wali Kelas'],
            ['bk',         'Guru BK'],
            ['piket',      'Piket'],
            ['perpus',     'Perpus'],
            ['sarpras',    'Sarpras'],
            ['kepsek',     'Kepsek'],
            ['asesor',     'Asesor'],
          ] as [$u, $lbl]): ?>
            <button type="button" class="glass-pill" onclick="fillDemo('<?= $u ?>')"><?= esc($lbl) ?></button>
          <?php endforeach; ?>
        </div>
      </div>

      <button type="submit" class="btn-glossy w-100 py-3 mt-1">
        <span>Masuk ke Portal</span>
        <i class="bi bi-arrow-right"></i>
      </button>
    </form>

    <div class="mt-4 pt-3 text-center" style="border-top:1px solid var(--divider)">
      <div class="mb-2">
        <a href="<?= site_url('presensi/izin-ortu') ?>" class="glass-pill px-3 py-1 rounded-pill" style="font-size:0.74rem;font-weight:700">
          <i class="bi bi-envelope-paper-heart text-success"></i> Portal Izin Orang Tua (Tanpa Login)
        </a>
      </div>
      <div class="text-muted" style="font-size:0.71rem">
        Ekosistem Digital &amp; Muara Akreditasi BAN-PDM &bull; TA 2026/2027
      </div>
    </div>
  </div>
</section>

<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/sim-vendor-kit.js') ?>"></script>
<script src="<?= base_url('assets/js/sim-app.js') ?>"></script>
<script>
function fillDemo(u) {
  document.getElementById('username').value = u;
  document.getElementById('password').value = 'Sim12345!';
  document.getElementById('username').focus();
}
document.getElementById('btnTogglePass').addEventListener('click', function () {
  var inp = document.getElementById('password');
  inp.type = inp.type === 'password' ? 'text' : 'password';
  this.innerHTML = inp.type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
});
</script>
</body>
</html>
