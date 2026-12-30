<?php
$roles    = $authRoles ?? [];
$can      = static fn (string $perm): bool => isset($auth) ? $auth->can($perm, $authUser) : false;
$roleCode = (string) ($authUser['role'] ?? 'guru');
$roleLbl  = sim_role_label($roleCode);
$menuKey  = (string) ($activeMenu ?? 'portal');

// Determine active App Scope from $activeMenu so sidebar ONLY renders menus for the opened app
$appScope = match (true) {
    $menuKey === 'portal'                                        => 'portal',
    str_starts_with($menuKey, 'master_') || $menuKey === 'kartu' => 'master',
    str_starts_with($menuKey, 'presensi_') || $menuKey === 'wa'  => 'presensi',
    $menuKey === 'lapor'                                         => 'lapor',
    str_starts_with($menuKey, 'bk_')                             => 'bk',
    $menuKey === 'sarpras' || $menuKey === 'sarpras_maint'       => 'sarpras',
    $menuKey === 'perpus'                                        => 'perpus',
    str_starts_with($menuKey, 'siakad_')                         => 'siakad',
    $menuKey === 'spmi' || $menuKey === 'spmi_asesor'            => 'spmi',
    default                                                      => 'portal',
};

$appMetaMap = [
    'master'   => ['name' => 'Master Data & Kartu',  'icon' => 'bi-database-fill',       'sq' => 'sq-master'],
    'presensi' => ['name' => 'E-Presensi & WA',      'icon' => 'bi-qr-code-scan',        'sq' => 'sq-presensi'],
    'lapor'    => ['name' => 'Portal Lapor Guru',    'icon' => 'bi-flag-fill',           'sq' => 'sq-lapor'],
    'bk'       => ['name' => 'E-BK & Prestasi',      'icon' => 'bi-shield-exclamation',  'sq' => 'sq-bk'],
    'sarpras'  => ['name' => 'Sarpras Bengkel',      'icon' => 'bi-wrench-adjustable',   'sq' => 'sq-sarpras'],
    'perpus'   => ['name' => 'Perpustakaan Digital', 'icon' => 'bi-book-half',           'sq' => 'sq-perpus'],
    'siakad'   => ['name' => 'SIAKAD & Kurikulum',   'icon' => 'bi-mortarboard-fill',    'sq' => 'sq-siakad'],
    'spmi'     => ['name' => 'Portal SPMI (PPEPP)',  'icon' => 'bi-award-fill',          'sq' => 'sq-spmi'],
];
$curAppMeta = $appMetaMap[$appScope] ?? ['name' => 'Portal Ekosistem', 'icon' => 'bi-grid-3x3-gap-fill', 'sq' => 'sq-siakad'];
$isPortalMode = ($appScope === 'portal');

// Quick App Switcher items authorized for current role
$switcherApps = [];
if ($can('master.manage') || $can('kartu.print')) {
    $mUrl = $can('master.manage') ? site_url('master/siswa') : site_url('kartu');
    $switcherApps[] = ['key' => 'master', 'label' => 'Master Data', 'url' => $mUrl, 'icon' => 'bi-database-fill', 'sq' => 'sq-master', 'msg' => 'Membuka Master Data & Kartu...'];
}
if ($can('presensi.scan') || $can('presensi.rekap')) {
    $pUrl = $can('presensi.scan') ? site_url('presensi/scan') : site_url('presensi/rekap');
    $switcherApps[] = ['key' => 'presensi', 'label' => 'E-Presensi', 'url' => $pUrl, 'icon' => 'bi-qr-code-scan', 'sq' => 'sq-presensi', 'msg' => 'Membuka E-Presensi & WA...'];
}
if ($can('lapor.submit')) {
    $switcherApps[] = ['key' => 'lapor', 'label' => 'Lapor Guru', 'url' => site_url('lapor'), 'icon' => 'bi-flag-fill', 'sq' => 'sq-lapor', 'msg' => 'Membuka Portal Lapor Guru...'];
}
if ($can('bk.validate') || $can('bk.manage') || $can('bk.konseling_private')) {
    $bUrl = $can('bk.konseling_private') ? site_url('bk/konseling') : ($can('bk.manage') ? site_url('bk') : site_url('bk/validasi'));
    $switcherApps[] = ['key' => 'bk', 'label' => 'E-BK & Poin', 'url' => $bUrl, 'icon' => 'bi-shield-exclamation', 'sq' => 'sq-bk', 'msg' => 'Membuka Bimbingan Konseling...'];
}
if ($can('sarpras.manage')) {
    $switcherApps[] = ['key' => 'sarpras', 'label' => 'Sarpras', 'url' => site_url('sarpras'), 'icon' => 'bi-wrench-adjustable', 'sq' => 'sq-sarpras', 'msg' => 'Membuka Sarpras Bengkel...'];
}
if ($can('perpus.manage')) {
    $switcherApps[] = ['key' => 'perpus', 'label' => 'Perpustakaan', 'url' => site_url('perpus'), 'icon' => 'bi-book-half', 'sq' => 'sq-perpus', 'msg' => 'Membuka Perpustakaan Digital...'];
}
if ($can('siakad.guru') || $can('siakad.manage')) {
    $switcherApps[] = ['key' => 'siakad', 'label' => 'SIAKAD', 'url' => site_url('siakad'), 'icon' => 'bi-mortarboard-fill', 'sq' => 'sq-siakad', 'msg' => 'Membuka SIAKAD & Kurikulum...'];
}
if ($can('spmi.view')) {
    $sUrl = $can('spmi.manage') ? site_url('spmi') : site_url('spmi/asesor');
    $switcherApps[] = ['key' => 'spmi', 'label' => 'Portal SPMI', 'url' => $sUrl, 'icon' => 'bi-award-fill', 'sq' => 'sq-spmi', 'msg' => 'Membuka Portal SPMI...'];
}

$initials = 'SM';
if (! empty($authUser['nama_lengkap'])) {
    $parts = preg_split('/\s+/', trim((string) $authUser['nama_lengkap'])) ?: [];
    $initials = strtoupper(substr($parts[0] ?? 'S', 0, 1) . substr($parts[1] ?? ($parts[0] ?? 'M'), 0, 1));
}
?>
<!DOCTYPE html>
<html lang="id" class="theme-dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($pageTitle ?? 'SIM Terpadu SMKN 1 Masbagik') ?> — SMKN 1 Masbagik</title>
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
  <?= $this->renderSection('styles') ?>
</head>
<body
  data-app="<?= esc($appScope) ?>"
  class="<?= $isPortalMode ? 'sim-portal-mode' : '' ?>"
  data-flash-success="<?= esc((string) session()->getFlashdata('success')) ?>"
  data-flash-error="<?= esc((string) session()->getFlashdata('error')) ?>"
>

<!-- Ambient Aurora Mesh Orbs -->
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
    <div class="sim-loader-text" id="simLoaderText">Menyiapkan <?= esc($curAppMeta['name']) ?>...</div>
    <div class="sim-loader-bar"><div class="sim-loader-bar-fill"></div></div>
  </div>
</div>

<div class="sim-shell">
  <?php if (! $isPortalMode): ?>
  <aside class="sim-sidebar" id="simSidebar">
    <div class="sim-sidebar-brand">
      <div class="sim-squircle sim-sidebar-app-sq <?= esc($curAppMeta['sq']) ?>">
        <i class="bi <?= esc($curAppMeta['icon']) ?>"></i>
      </div>
      <div class="sim-brand-text">
        <div class="sim-brand-title"><?= esc($curAppMeta['name']) ?></div>
        <div class="sim-brand-sub">SMKN 1 Masbagik</div>
      </div>
    </div>

    <!-- Prominent Back to Portal Icon Button -->
    <?php if (! ($isAsesor ?? false)): ?>
    <div class="sim-sidebar-back-wrap">
      <a href="<?= site_url('portal') ?>" class="btn-glossy w-100 py-2" style="font-size:0.78rem" data-load-msg="Kembali ke Portal Icon...">
        <i class="bi bi-grid-3x3-gap-fill"></i>
        <span>Kembali ke Portal Icon</span>
      </a>
    </div>
    <?php endif; ?>

    <!-- Scoped Navigation: ONLY menus for the currently opened application & logged-in role -->
    <nav class="sim-sidebar-nav">
      <?php if ($appScope === 'master'): ?>
        <div class="sim-nav-section">Menu Master Data</div>
        <?php if ($can('master.manage')): ?>
          <a href="<?= site_url('master/ta-jurusan') ?>" class="sim-nav-link <?= $menuKey === 'master_ta' ? 'active' : '' ?>"><i class="bi bi-calendar2-week"></i><span>TA &amp; Jurusan</span></a>
          <a href="<?= site_url('master/guru') ?>" class="sim-nav-link <?= $menuKey === 'master_guru' ? 'active' : '' ?>"><i class="bi bi-person-badge"></i><span>Data Guru &amp; Staf</span></a>
          <a href="<?= site_url('master/rombel') ?>" class="sim-nav-link <?= $menuKey === 'master_rombel' ? 'active' : '' ?>"><i class="bi bi-diagram-3"></i><span>Master Rombel</span></a>
          <a href="<?= site_url('master/siswa') ?>" class="sim-nav-link <?= $menuKey === 'master_siswa' ? 'active' : '' ?>"><i class="bi bi-people"></i><span>Data Siswa</span></a>
          <a href="<?= site_url('master/import-csv') ?>" class="sim-nav-link"><i class="bi bi-file-earmark-spreadsheet"></i><span>Import CSV Dapodik</span></a>
          <a href="<?= site_url('master/users') ?>" class="sim-nav-link <?= $menuKey === 'master_users' ? 'active' : '' ?>"><i class="bi bi-shield-lock"></i><span>Akun SSO</span></a>
        <?php endif; ?>
        <?php if ($can('kartu.print')): ?>
          <a href="<?= site_url('kartu') ?>" class="sim-nav-link <?= $menuKey === 'kartu' ? 'active' : '' ?>"><i class="bi bi-credit-card-2-front"></i><span>Studio Kartu CR80</span></a>
        <?php endif; ?>

      <?php elseif ($appScope === 'presensi'): ?>
        <div class="sim-nav-section">Menu E-Presensi</div>
        <?php if ($can('presensi.scan')): ?>
          <a href="<?= site_url('presensi/scan') ?>" class="sim-nav-link <?= $menuKey === 'presensi_scan' ? 'active' : '' ?>"><i class="bi bi-qr-code-scan"></i><span>Kios Scan Gerbang</span></a>
        <?php endif; ?>
        <?php if ($can('presensi.rekap')): ?>
          <a href="<?= site_url('presensi/rekap') ?>" class="sim-nav-link <?= $menuKey === 'presensi_rekap' ? 'active' : '' ?>">
            <i class="bi bi-clipboard2-check"></i><span>Rekap &amp; Validasi Izin</span>
            <?php if (($navBadges['izin'] ?? 0) > 0): ?><span class="sim-nav-pill sim-badge-amber"><?= (int) $navBadges['izin'] ?></span><?php endif; ?>
          </a>
        <?php endif; ?>
        <?php if ($can('wa.manage')): ?>
          <a href="<?= site_url('wa') ?>" class="sim-nav-link <?= $menuKey === 'wa' ? 'active' : '' ?>">
            <i class="bi bi-whatsapp"></i><span>Antrean WA Outbox</span>
            <?php if (($navBadges['wa'] ?? 0) > 0): ?><span class="sim-nav-pill sim-badge-indigo"><?= (int) $navBadges['wa'] ?></span><?php endif; ?>
          </a>
        <?php endif; ?>
        <?php if ($can('master.manage')): ?>
          <a href="<?= site_url('presensi/pengaturan') ?>" class="sim-nav-link <?= $menuKey === 'presensi_pengaturan' ? 'active' : '' ?>"><i class="bi bi-sliders"></i><span>Jam &amp; WA Gateway</span></a>
        <?php endif; ?>

      <?php elseif ($appScope === 'lapor'): ?>
        <div class="sim-nav-section">Menu Lapor Guru</div>
        <a href="<?= site_url('lapor') ?>" class="sim-nav-link active"><i class="bi bi-flag-fill"></i><span>Form &amp; Riwayat Laporan</span></a>
        <?php if ($can('bk.validate')): ?>
          <a href="<?= site_url('bk/validasi') ?>" class="sim-nav-link" data-load-msg="Membuka Antrean Validasi E-BK...">
            <i class="bi bi-patch-check"></i><span>Validasi Laporan</span>
            <?php if (($navBadges['lapor'] ?? 0) > 0): ?><span class="sim-nav-pill sim-badge-rose"><?= (int) $navBadges['lapor'] ?></span><?php endif; ?>
          </a>
        <?php endif; ?>

      <?php elseif ($appScope === 'bk'): ?>
        <div class="sim-nav-section">Menu Bimbingan Konseling</div>
        <?php if ($can('bk.manage')): ?>
          <a href="<?= site_url('bk') ?>" class="sim-nav-link <?= $menuKey === 'bk_index' ? 'active' : '' ?>"><i class="bi bi-shield-exclamation"></i><span>Ambang Poin &amp; Prestasi</span></a>
        <?php endif; ?>
        <?php if ($can('bk.validate')): ?>
          <a href="<?= site_url('bk/validasi') ?>" class="sim-nav-link <?= $menuKey === 'bk_validasi' ? 'active' : '' ?>">
            <i class="bi bi-patch-check"></i><span>Validasi Laporan</span>
            <?php if (($navBadges['lapor'] ?? 0) > 0): ?><span class="sim-nav-pill sim-badge-rose"><?= (int) $navBadges['lapor'] ?></span><?php endif; ?>
          </a>
        <?php endif; ?>
        <?php if ($can('bk.konseling_private')): ?>
          <a href="<?= site_url('bk/konseling') ?>" class="sim-nav-link <?= $menuKey === 'bk_konseling' ? 'active' : '' ?>"><i class="bi bi-lock-fill"></i><span>Konseling Privat BK</span></a>
        <?php endif; ?>

      <?php elseif ($appScope === 'sarpras'): ?>
        <div class="sim-nav-section">Menu Sarpras Bengkel</div>
        <a href="<?= site_url('sarpras') ?>" class="sim-nav-link <?= $menuKey === 'sarpras' ? 'active' : '' ?>"><i class="bi bi-wrench-adjustable"></i><span>Sirkulasi &amp; Aset Bengkel</span></a>
        <a href="<?= site_url('sarpras/maintenance') ?>" class="sim-nav-link <?= $menuKey === 'sarpras_maint' ? 'active' : '' ?>"><i class="bi bi-tools"></i><span>Log Pemeliharaan</span></a>
        <a href="<?= site_url('sarpras/stiker') ?>" target="_blank" class="sim-nav-link"><i class="bi bi-upc"></i><span>Cetak Stiker Barcode</span></a>

      <?php elseif ($appScope === 'perpus'): ?>
        <div class="sim-nav-section">Menu Perpustakaan</div>
        <a href="<?= site_url('perpus') ?>" class="sim-nav-link <?= $menuKey === 'perpus' ? 'active' : '' ?>"><i class="bi bi-book-half"></i><span>Sirkulasi &amp; Katalog Buku</span></a>
        <a href="<?= site_url('sarpras/stiker') ?>" target="_blank" class="sim-nav-link"><i class="bi bi-upc"></i><span>Cetak Stiker Buku</span></a>

      <?php elseif ($appScope === 'siakad'): ?>
        <div class="sim-nav-section"><?= $can('siakad.manage') ? 'Menu Waka Kurikulum' : 'Menu Akademik Guru' ?></div>
        <a href="<?= site_url('siakad') ?>" class="sim-nav-link <?= $menuKey === 'siakad_dash' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i><span><?= $can('siakad.manage') ? 'Dashboard Waka & KBM' : 'Dashboard Guru' ?></span></a>
        <a href="<?= site_url('siakad/jurnal') ?>" class="sim-nav-link <?= $menuKey === 'siakad_jurnal' ? 'active' : '' ?>"><i class="bi bi-journal-text"></i><span><?= $can('siakad.manage') ? 'Jurnal Mengajar' : 'Jurnal Mengajar Saya' ?></span></a>
        <a href="<?= site_url('siakad/perangkat') ?>" class="sim-nav-link <?= $menuKey === 'siakad_perangkat' ? 'active' : '' ?>"><i class="bi bi-folder2-open"></i><span><?= $can('siakad.manage') ? 'Validasi Perangkat Ajar' : 'Perangkat Ajar Saya' ?></span></a>
        <?php if ($can('siakad.manage')): ?>
          <a href="<?= site_url('siakad/jadwal') ?>" class="sim-nav-link <?= $menuKey === 'siakad_jadwal' ? 'active' : '' ?>"><i class="bi bi-calendar3"></i><span>Jadwal &amp; Kalender PKL</span></a>
          <a href="<?= site_url('siakad/supervisi') ?>" class="sim-nav-link <?= $menuKey === 'siakad_supervisi' ? 'active' : '' ?>"><i class="bi bi-award"></i><span>Supervisi Akademik</span></a>
        <?php endif; ?>

      <?php elseif ($appScope === 'spmi'): ?>
        <div class="sim-nav-section">Menu Portal SPMI</div>
        <?php if ($can('spmi.manage')): ?>
          <a href="<?= site_url('spmi?stage=p1') ?>" class="sim-nav-link <?= $menuKey === 'spmi' && ($stage ?? '') === 'p1' ? 'active' : '' ?>"><i class="bi bi-1-circle"></i><span>P1 • Penetapan</span></a>
          <a href="<?= site_url('spmi?stage=p2') ?>" class="sim-nav-link <?= $menuKey === 'spmi' && (($stage ?? 'p2') === 'p2') ? 'active' : '' ?>"><i class="bi bi-2-circle"></i><span>P2 • Pelaksanaan Live</span></a>
          <a href="<?= site_url('spmi?stage=e') ?>" class="sim-nav-link <?= $menuKey === 'spmi' && ($stage ?? '') === 'e' ? 'active' : '' ?>"><i class="bi bi-3-circle"></i><span>E • Evaluasi AMI</span></a>
          <a href="<?= site_url('spmi?stage=p3') ?>" class="sim-nav-link <?= $menuKey === 'spmi' && ($stage ?? '') === 'p3' ? 'active' : '' ?>"><i class="bi bi-4-circle"></i><span>P3/P4 • RTL &amp; Kepsek</span></a>
        <?php endif; ?>
        <a href="<?= site_url('spmi/asesor') ?>" class="sim-nav-link <?= $menuKey === 'spmi_asesor' ? 'active' : '' ?>"><i class="bi bi-eye"></i><span>Mode Visitasi Asesor</span></a>
      <?php endif; ?>

      <?php if (! ($isAsesor ?? false) && count($switcherApps) > 1): ?>
        <div class="sim-nav-section mt-3">Pindah Cepat Aplikasi</div>
        <div class="sim-sidebar-quick-grid">
          <?php foreach ($switcherApps as $sa): ?>
            <a href="<?= $sa['url'] ?>" title="<?= esc($sa['label']) ?>" class="sim-squircle sim-quick-sq <?= esc($sa['sq']) ?>" data-load-msg="<?= esc($sa['msg']) ?>">
              <i class="bi <?= esc($sa['icon']) ?>"></i>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </nav>

    <div class="sim-sidebar-footer">
      <div class="d-flex align-items-center justify-content-between small text-muted mb-2" style="font-size:0.7rem">
        <span>TA <?= esc($activeTa['nama'] ?? '2026/2027') ?></span>
        <span class="font-mono-code fw-bold">WITA</span>
      </div>
      <form action="<?= site_url('logout') ?>" method="post" data-load-form="Menutup sesi SSO...">
        <?= csrf_field() ?>
        <button type="submit" class="btn-sim btn-soft-rose btn-sim-sm w-100">
          <i class="bi bi-box-arrow-right"></i><span>Keluar SSO</span>
        </button>
      </form>
    </div>
  </aside>

  <div class="sim-backdrop" id="simBackdrop"></div>
  <?php endif; ?>

  <div class="sim-main">
    <header class="sim-topbar">
      <div class="sim-topbar-left">
        <?php if ($isPortalMode): ?>
          <a href="<?= site_url('portal') ?>" class="d-flex align-items-center gap-2 text-decoration-none min-w-0">
            <div class="sim-squircle sq-siakad flex-shrink-0" style="width:36px;height:36px;border-radius:11px">
              <img src="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>" alt="SMKN 1 Masbagik" style="width:24px;height:24px;object-fit:contain">
            </div>
            <div class="min-w-0 d-none d-sm-block" style="line-height:1.15">
              <div class="fw-extrabold text-truncate" style="font-size:0.88rem;color:var(--text-primary)">SMKN 1 Masbagik</div>
              <div class="font-mono-code text-muted text-truncate" style="font-size:0.68rem" data-wita-clock="full">WITA</div>
            </div>
          </a>
        <?php else: ?>
          <button type="button" class="btn-icon-sm" id="simSidebarToggle" title="Toggle Sidebar"><i class="bi bi-list fs-5"></i></button>
          <?php if (! ($isAsesor ?? false)): ?>
            <a href="<?= site_url('portal') ?>" class="glass-pill px-3 py-1 rounded-3 d-none d-sm-inline-flex" style="font-size:0.75rem;font-weight:700" data-load-msg="Kembali ke Portal Icon...">
              <i class="bi bi-grid-3x3-gap-fill"></i><span>Portal Icon</span>
            </a>
          <?php endif; ?>
          <div class="min-w-0" style="line-height:1.18">
            <h1 class="sim-page-title"><?= esc($pageTitle ?? $curAppMeta['name']) ?></h1>
            <div class="small text-muted d-none d-md-flex align-items-center gap-2" style="font-size:0.7rem">
              <span><?= esc($roleLbl) ?></span>
              <span>&bull;</span>
              <span class="font-mono-code" data-wita-clock="time">--:--:-- WITA</span>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($isPortalMode): ?>
        <div class="d-none d-md-block flex-grow-1" style="max-width:340px">
          <div class="position-relative">
            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size:0.8rem"></i>
            <input type="text" id="searchIconInput" class="form-control form-control-sm ps-5" placeholder="Cari aplikasi...">
          </div>
        </div>
      <?php endif; ?>

      <div class="sim-topbar-right">
        <form action="<?= site_url('switch-ta') ?>" method="post" class="d-none d-lg-flex align-items-center" data-load-form="Mengganti Tahun Ajaran...">
          <?= csrf_field() ?>
          <select name="id_tahun_ajaran" onchange="this.form.submit()" class="form-select form-select-sm" style="width:auto;min-width:150px;font-weight:700">
            <?php foreach (($allTa ?? []) as $taRow): ?>
              <option value="<?= (int) $taRow['id'] ?>" <?= (int) $taRow['id'] === (int) ($activeTa['id'] ?? 0) ? 'selected' : '' ?>>
                TA <?= esc($taRow['nama']) ?> (<?= esc($taRow['semester']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </form>

        <button type="button" onclick="SimTheme.toggle()" class="btn-icon-sm" title="Ganti Tema Dark / Light Glossy">
          <span data-theme-icon><i class="bi bi-sun-fill" style="color:#FBBF24"></i></span>
        </button>

        <div class="sim-user-chip">
          <span class="sim-avatar"><?= esc($initials) ?></span>
          <div class="d-none d-sm-block" style="line-height:1.15">
            <div class="fw-bold" style="font-size:0.77rem"><?= esc($authUser['nama_lengkap'] ?? 'Pengguna') ?></div>
            <div class="text-muted" style="font-size:0.66rem"><?= esc($roleLbl) ?></div>
          </div>
        </div>

        <?php if ($isPortalMode): ?>
          <form action="<?= site_url('logout') ?>" method="post" class="m-0" data-load-form="Menutup sesi SSO...">
            <?= csrf_field() ?>
            <button type="submit" class="btn-icon-sm btn-soft-rose" title="Keluar SSO"><i class="bi bi-box-arrow-right"></i></button>
          </form>
        <?php endif; ?>
      </div>
    </header>

    <main class="<?= $isPortalMode ? 'sim-launchpad-wrap' : 'sim-content' ?>">
      <?php if ($isAsesor ?? false): ?>
        <div class="sim-banner-readonly">
          <i class="bi bi-shield-check fs-5"></i>
          <span><strong>Mode Visitasi Asesor (100% Read-Only):</strong> Tinjau bukti kinerja lintas modul secara bebas tanpa risiko perubahan data.</span>
        </div>
      <?php elseif ($isArchive ?? false): ?>
        <div class="sim-banner-readonly">
          <i class="bi bi-archive fs-5"></i>
          <span><strong>Mode Arsip Tahun Ajaran <?= esc($activeTa['nama'] ?? '') ?>:</strong> Seluruh data bersifat Read-Only.</span>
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
