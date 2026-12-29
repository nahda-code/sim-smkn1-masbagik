<?php
$roles = $authRoles ?? [];
$can   = static fn (string $perm): bool => isset($auth) ? $auth->can($perm, $authUser) : false;
$initials = 'SM';
if (! empty($authUser['nama_lengkap'])) {
    $parts = preg_split('/\s+/', trim((string) $authUser['nama_lengkap'])) ?: [];
    $initials = strtoupper(substr($parts[0] ?? 'S', 0, 1) . substr($parts[1] ?? ($parts[0] ?? 'M'), 0, 1));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($pageTitle ?? 'SIM Terpadu SMKN 1 Masbagik') ?> — SMKN 1 Masbagik</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/sim-theme.css') ?>">
  <?= $this->renderSection('styles') ?>
</head>
<body
  data-flash-success="<?= esc((string) session()->getFlashdata('success')) ?>"
  data-flash-error="<?= esc((string) session()->getFlashdata('error')) ?>"
>
<div class="sim-shell">
  <aside class="sim-sidebar" id="simSidebar">
    <div class="sim-sidebar-brand">
      <img src="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>" alt="Logo SMKN 1 Masbagik" class="sim-brand-logo">
      <div class="sim-brand-text">
        <div class="sim-brand-title">SMKN 1 MASBAGIK</div>
        <div class="sim-brand-sub">Portal Terpadu &amp; SPMI</div>
      </div>
    </div>

    <nav class="sim-sidebar-nav">
      <div class="sim-nav-section">Utama</div>
      <?php if (! ($isAsesor ?? false)): ?>
        <a href="<?= site_url('portal') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'portal' ? 'active' : '' ?>">
          <i class="bi bi-grid-1x2-fill"></i><span>Dashboard Portal</span>
        </a>
      <?php endif; ?>

      <?php if ($can('master.manage') || $can('kartu.print')): ?>
        <div class="sim-nav-section">Master Data &amp; Kartu</div>
        <?php if ($can('master.manage')): ?>
          <a href="<?= site_url('master/ta-jurusan') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'master_ta' ? 'active' : '' ?>">
            <i class="bi bi-calendar2-week"></i><span>TA &amp; Jurusan</span>
          </a>
          <a href="<?= site_url('master/guru') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'master_guru' ? 'active' : '' ?>">
            <i class="bi bi-person-badge"></i><span>Data Guru &amp; Staf</span>
          </a>
          <a href="<?= site_url('master/rombel') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'master_rombel' ? 'active' : '' ?>">
            <i class="bi bi-diagram-3"></i><span>Master Rombel</span>
          </a>
          <a href="<?= site_url('master/siswa') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'master_siswa' ? 'active' : '' ?>">
            <i class="bi bi-people"></i><span>Data Siswa</span>
          </a>
          <a href="<?= site_url('master/users') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'master_users' ? 'active' : '' ?>">
            <i class="bi bi-shield-lock"></i><span>Akun SSO</span>
          </a>
        <?php endif; ?>
        <a href="<?= site_url('kartu') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'kartu' ? 'active' : '' ?>">
          <i class="bi bi-credit-card-2-front"></i><span>Cetak Kartu CR80</span>
        </a>
      <?php endif; ?>

      <?php if ($can('presensi.scan') || $can('presensi.rekap')): ?>
        <div class="sim-nav-section">E-Presensi &amp; WA</div>
        <?php if ($can('presensi.scan')): ?>
          <a href="<?= site_url('presensi/scan') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'presensi_scan' ? 'active' : '' ?>">
            <i class="bi bi-qr-code-scan"></i><span>Kios Scan Gerbang</span>
          </a>
        <?php endif; ?>
        <?php if ($can('presensi.rekap')): ?>
          <a href="<?= site_url('presensi/rekap') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'presensi_rekap' ? 'active' : '' ?>">
            <i class="bi bi-clipboard2-check"></i><span>Rekap &amp; Validasi Izin</span>
            <?php if (($navBadges['izin'] ?? 0) > 0): ?>
              <span class="sim-nav-pill sim-badge-amber"><?= (int) $navBadges['izin'] ?></span>
            <?php endif; ?>
          </a>
        <?php endif; ?>
        <?php if ($can('wa.manage')): ?>
          <a href="<?= site_url('wa') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'wa' ? 'active' : '' ?>">
            <i class="bi bi-whatsapp"></i><span>Antrean WA Outbox</span>
            <?php if (($navBadges['wa'] ?? 0) > 0): ?>
              <span class="sim-nav-pill sim-badge-indigo"><?= (int) $navBadges['wa'] ?></span>
            <?php endif; ?>
          </a>
          <a href="<?= site_url('presensi/pengaturan') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'presensi_pengaturan' ? 'active' : '' ?>">
            <i class="bi bi-sliders"></i><span>Jam &amp; WA Gateway</span>
          </a>
        <?php endif; ?>
      <?php endif; ?>

      <?php if ($can('lapor.submit') || $can('bk.validate') || $can('bk.manage')): ?>
        <div class="sim-nav-section">Pelaporan &amp; E-BK</div>
        <?php if ($can('lapor.submit')): ?>
          <a href="<?= site_url('lapor') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'lapor' ? 'active' : '' ?>">
            <i class="bi bi-flag"></i><span>Portal Lapor Guru</span>
          </a>
        <?php endif; ?>
        <?php if ($can('bk.validate')): ?>
          <a href="<?= site_url('bk/validasi') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'bk_validasi' ? 'active' : '' ?>">
            <i class="bi bi-patch-check"></i><span>Validasi Laporan</span>
            <?php if (($navBadges['lapor'] ?? 0) > 0): ?>
              <span class="sim-nav-pill sim-badge-rose"><?= (int) $navBadges['lapor'] ?></span>
            <?php endif; ?>
          </a>
        <?php endif; ?>
        <?php if ($can('bk.manage')): ?>
          <a href="<?= site_url('bk') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'bk_index' ? 'active' : '' ?>">
            <i class="bi bi-heart-pulse"></i><span>Poin, Surat &amp; Prestasi</span>
          </a>
        <?php endif; ?>
        <?php if ($can('bk.konseling_private')): ?>
          <a href="<?= site_url('bk/konseling') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'bk_konseling' ? 'active' : '' ?>">
            <i class="bi bi-lock"></i><span>Konseling Privat BK</span>
          </a>
        <?php endif; ?>
      <?php endif; ?>

      <?php if ($can('sarpras.manage') || $can('perpus.manage')): ?>
        <div class="sim-nav-section">Sarpras &amp; Perpus</div>
        <?php if ($can('sarpras.manage')): ?>
          <a href="<?= site_url('sarpras') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'sarpras' ? 'active' : '' ?>">
            <i class="bi bi-tools"></i><span>Sarpras Bengkel</span>
          </a>
          <a href="<?= site_url('sarpras/maintenance') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'sarpras_maint' ? 'active' : '' ?>">
            <i class="bi bi-wrench-adjustable"></i><span>Log Pemeliharaan</span>
          </a>
        <?php endif; ?>
        <?php if ($can('perpus.manage')): ?>
          <a href="<?= site_url('perpus') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'perpus' ? 'active' : '' ?>">
            <i class="bi bi-book"></i><span>Perpustakaan</span>
          </a>
        <?php endif; ?>
      <?php endif; ?>

      <?php if ($can('siakad.guru') || $can('siakad.manage')): ?>
        <div class="sim-nav-section">SIAKAD &amp; Kurikulum</div>
        <a href="<?= site_url('siakad') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'siakad_dash' ? 'active' : '' ?>">
          <i class="bi bi-mortarboard"></i><span>Dashboard SIAKAD</span>
        </a>
        <a href="<?= site_url('siakad/jurnal') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'siakad_jurnal' ? 'active' : '' ?>">
          <i class="bi bi-journal-text"></i><span>Jurnal Mengajar</span>
        </a>
        <a href="<?= site_url('siakad/perangkat') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'siakad_perangkat' ? 'active' : '' ?>">
          <i class="bi bi-folder2-open"></i><span>Perangkat Ajar</span>
        </a>
        <?php if ($can('siakad.manage')): ?>
          <a href="<?= site_url('siakad/jadwal') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'siakad_jadwal' ? 'active' : '' ?>">
            <i class="bi bi-calendar3"></i><span>Jadwal &amp; Kalender PKL</span>
          </a>
          <a href="<?= site_url('siakad/supervisi') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'siakad_supervisi' ? 'active' : '' ?>">
            <i class="bi bi-award"></i><span>Supervisi Akademik</span>
          </a>
        <?php endif; ?>
      <?php endif; ?>

      <?php if ($can('spmi.view')): ?>
        <div class="sim-nav-section">Muara Mutu (SPMI)</div>
        <?php if ($can('spmi.manage')): ?>
          <a href="<?= site_url('spmi') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'spmi' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line-fill"></i><span>Portal SPMI (PPEPP)</span>
          </a>
        <?php endif; ?>
        <a href="<?= site_url('spmi/asesor') ?>" class="sim-nav-link <?= ($activeMenu ?? '') === 'spmi_asesor' ? 'active' : '' ?>">
          <i class="bi bi-eye"></i><span>Mode Visitasi Asesor</span>
        </a>
      <?php endif; ?>
    </nav>

    <div class="sim-sidebar-footer">
      <a href="<?= site_url('presensi/izin-ortu') ?>" target="_blank" class="btn-sim btn-soft-emerald btn-sim-sm w-100 mb-2">
        <i class="bi bi-envelope-paper-heart"></i><span class="sim-hide-mini">Portal Izin Ortu</span>
      </a>
      <form action="<?= site_url('logout') ?>" method="post">
        <?= csrf_field() ?>
        <button type="submit" class="btn-sim btn-soft-rose btn-sim-sm w-100">
          <i class="bi bi-box-arrow-right"></i><span class="sim-hide-mini">Keluar SSO</span>
        </button>
      </form>
    </div>
  </aside>

  <div class="sim-backdrop" id="simBackdrop"></div>

  <div class="sim-main">
    <header class="sim-topbar">
      <div class="sim-topbar-left">
        <button type="button" class="btn-icon-sm btn-soft-slate" id="simSidebarToggle" title="Lipat / Buka Menu">
          <i class="bi bi-list fs-5"></i>
        </button>
        <h1 class="sim-page-title"><?= esc($pageTitle ?? 'Dashboard') ?></h1>
      </div>

      <div class="sim-topbar-right">
        <form action="<?= site_url('switch-ta') ?>" method="post" class="d-none d-md-flex align-items-center gap-1">
          <?= csrf_field() ?>
          <select name="id_tahun_ajaran" onchange="this.form.submit()" class="form-select form-select-sm" style="width:auto;min-width:155px;font-weight:600">
            <?php foreach (($allTa ?? []) as $taRow): ?>
              <option value="<?= (int) $taRow['id'] ?>" <?= (int) $taRow['id'] === (int) ($activeTa['id'] ?? 0) ? 'selected' : '' ?>>
                TA <?= esc($taRow['nama']) ?> (<?= esc($taRow['semester']) ?>)<?= (int) $taRow['is_active'] === 1 ? ' • Aktif' : ' • Arsip' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </form>

        <div class="sim-user-chip">
          <span class="sim-avatar"><?= esc($initials) ?></span>
          <div class="d-none d-sm-block" style="line-height:1.15">
            <div class="fw-bold" style="font-size:0.79rem"><?= esc($authUser['nama_lengkap'] ?? 'Pengguna') ?></div>
            <div class="text-muted" style="font-size:0.68rem"><?= esc(sim_role_label((string) ($authUser['role'] ?? 'guru'))) ?></div>
          </div>
        </div>
      </div>
    </header>

    <main class="sim-content">
      <?php if ($isAsesor ?? false): ?>
        <div class="sim-banner-readonly">
          <i class="bi bi-shield-check fs-5"></i>
          <span><strong>Mode Visitasi Asesor (100% Read-Only):</strong> Anda dapat melakukan uji petik grafik &amp; bukti transaksi pada rentang tanggal mana pun tanpa risiko perubahan data.</span>
        </div>
      <?php elseif ($isArchive ?? false): ?>
        <div class="sim-banner-readonly">
          <i class="bi bi-archive fs-5"></i>
          <span><strong>Mode Arsip Tahun Ajaran <?= esc($activeTa['nama'] ?? '') ?>:</strong> Seluruh data bersifat Read-Only. Pilih Tahun Ajaran aktif pada Topbar untuk melakukan perubahan.</span>
        </div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </main>
  </div>
</div>

<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/chartjs/chart.umd.min.js') ?>"></script>
<script src="<?= base_url('assets/js/sim-vendor-kit.js') ?>"></script>
<script src="<?= base_url('assets/js/sim-app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
