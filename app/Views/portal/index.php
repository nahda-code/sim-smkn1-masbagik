<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$can      = static fn (string $perm): bool => isset($auth) ? $auth->can($perm, $authUser) : false;
$roleCode = (string) ($authUser['role'] ?? 'guru');
$roleLbl  = sim_role_label($roleCode);
$hour     = (int) date('H');
$greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));

$apps = [];

if ($can('master.manage') || $can('kartu.print')) {
    $mUrl = $can('master.manage') ? site_url('master/siswa') : site_url('kartu');
    $apps[] = [
        'key'   => 'master',
        'title' => $can('master.manage') ? 'Master Data' : 'Cetak Kartu',
        'sub'   => $can('master.manage') ? 'Siswa, Guru & CR80' : 'CR80 QR & Barcode',
        'cat'   => 'pondasi',
        'icon'  => $can('master.manage') ? 'bi-database-fill' : 'bi-credit-card-2-front-fill',
        'sq'    => $can('master.manage') ? 'sq-master' : 'sq-kartu',
        'url'   => $mUrl,
        'badge' => 0,
        'load'  => 'Membuka Master Data & Kartu...',
    ];
}

if ($can('presensi.scan') || $can('presensi.rekap')) {
    $pUrl = $can('presensi.scan') ? site_url('presensi/scan') : site_url('presensi/rekap');
    $apps[] = [
        'key'   => 'presensi',
        'title' => 'E-Presensi',
        'sub'   => $can('presensi.scan') ? 'Scan Gerbang & WA' : 'Rekap & Validasi Izin',
        'cat'   => 'kesiswaan',
        'icon'  => 'bi-qr-code-scan',
        'sq'    => 'sq-presensi',
        'url'   => $pUrl,
        'badge' => (int) ($stats['pending_izin'] ?? 0) + (int) ($stats['wa_pending'] ?? 0),
        'load'  => 'Membuka E-Presensi & WA...',
    ];
}

if ($can('lapor.submit')) {
    $apps[] = [
        'key'   => 'lapor',
        'title' => 'Portal Lapor',
        'sub'   => 'Lapor Cepat Guru',
        'cat'   => 'kesiswaan',
        'icon'  => 'bi-flag-fill',
        'sq'    => 'sq-lapor',
        'url'   => site_url('lapor'),
        'badge' => 0,
        'load'  => 'Membuka Portal Lapor Guru...',
    ];
}

if ($can('bk.validate') || $can('bk.manage') || $can('bk.konseling_private')) {
    $bUrl = $can('bk.konseling_private') ? site_url('bk/konseling') : ($can('bk.manage') ? site_url('bk') : site_url('bk/validasi'));
    $apps[] = [
        'key'   => 'bk',
        'title' => 'E-BK & Poin',
        'sub'   => $can('bk.konseling_private') ? 'Ruang Privat & Surat' : 'Validasi & Prestasi',
        'cat'   => 'kesiswaan',
        'icon'  => 'bi-shield-exclamation',
        'sq'    => 'sq-bk',
        'url'   => $bUrl,
        'badge' => (int) ($stats['pending_lapor'] ?? 0),
        'load'  => 'Membuka Bimbingan Konseling...',
    ];
}

if ($can('sarpras.manage')) {
    $apps[] = [
        'key'   => 'sarpras',
        'title' => 'Sarpras',
        'sub'   => 'Bengkel & Sarana',
        'cat'   => 'sarpras',
        'icon'  => 'bi-wrench-adjustable',
        'sq'    => 'sq-sarpras',
        'url'   => site_url('sarpras'),
        'badge' => (int) ($stats['pinjam_aktif'] ?? 0),
        'load'  => 'Membuka Sarpras Bengkel...',
    ];
}

if ($can('perpus.manage')) {
    $apps[] = [
        'key'   => 'perpus',
        'title' => 'Perpustakaan',
        'sub'   => 'Katalog & Sirkulasi',
        'cat'   => 'sarpras',
        'icon'  => 'bi-book-half',
        'sq'    => 'sq-perpus',
        'url'   => site_url('perpus'),
        'badge' => 0,
        'load'  => 'Membuka Perpustakaan Digital...',
    ];
}

if ($can('siakad.guru') || $can('siakad.manage')) {
    $isWakaView = $can('siakad.manage');
    $apps[] = [
        'key'   => 'siakad',
        'title' => 'SIAKAD',
        'sub'   => $isWakaView ? 'Dashboard Waka & KBM' : 'Dashboard Guru & Jurnal',
        'cat'   => 'akademik',
        'icon'  => 'bi-mortarboard-fill',
        'sq'    => 'sq-siakad',
        'url'   => site_url('siakad'),
        'badge' => $isWakaView ? (int) ($stats['pend_perangkat'] ?? 0) : 0,
        'load'  => 'Membuka SIAKAD & Kurikulum...',
    ];
}

if ($can('spmi.view')) {
    $sUrl = $can('spmi.manage') ? site_url('spmi') : site_url('spmi/asesor');
    $apps[] = [
        'key'   => 'spmi',
        'title' => 'Portal SPMI',
        'sub'   => 'Muara BAN-PDM PPEPP',
        'cat'   => 'mutu',
        'icon'  => 'bi-award-fill',
        'sq'    => 'sq-spmi',
        'url'   => $sUrl,
        'badge' => (int) ($stats['rtl_pending'] ?? 0),
        'load'  => 'Membuka Portal SPMI...',
    ];
}
?>

<!-- Centered Launchpad Greeting & Category Filter Pills -->
<section class="sim-launchpad-hero">
  <div class="sim-ta-pulse-pill glass-panel">
    <span class="sim-pulse-dot"></span>
    <span>Tahun Ajaran Aktif <?= esc($activeTa['nama'] ?? '2026/2027') ?> <?= esc($activeTa['semester'] ?? 'Ganjil') ?></span>
  </div>
  <h1 class="sim-launchpad-greeting"><?= esc($greeting) ?>, <?= esc($authUser['nama_lengkap'] ?? 'Pengguna') ?> — <?= esc($roleLbl) ?></h1>
  <p class="sim-launchpad-sub">
    Sentuh ikon aplikasi di bawah untuk membuka dashboard khusus sesuai peran Anda (<?= count($apps) ?> aplikasi aktif).
  </p>

  <div class="sim-cat-pills">
    <button type="button" class="glass-pill active" data-cat-pill="all">Semua</button>
    <button type="button" class="glass-pill" data-cat-pill="pondasi">Pondasi</button>
    <button type="button" class="glass-pill" data-cat-pill="kesiswaan">Kesiswaan &amp; BK</button>
    <button type="button" class="glass-pill" data-cat-pill="akademik">Akademik</button>
    <button type="button" class="glass-pill" data-cat-pill="sarpras">Sarpras</button>
    <button type="button" class="glass-pill" data-cat-pill="mutu">Mutu SPMI</button>
  </div>
</section>

<!-- 3D Glossy Squircle Launchpad Grid -->
<div class="sim-launcher-grid">
  <?php foreach ($apps as $idx => $app): ?>
    <a href="<?= $app['url'] ?>" class="sim-app-tile" data-cat="<?= esc($app['cat']) ?>" style="animation-delay: <?= $idx * 45 ?>ms" data-load-msg="<?= esc($app['load']) ?>">
      <div class="sim-app-tile-icon-box">
        <div class="sim-squircle <?= esc($app['sq']) ?>">
          <i class="bi <?= esc($app['icon']) ?>"></i>
        </div>
        <?php if ($app['badge'] > 0): ?>
          <span class="sim-icon-badge"><?= (int) $app['badge'] ?></span>
        <?php endif; ?>
      </div>
      <div class="sim-app-title"><?= esc($app['title']) ?></div>
      <div class="sim-app-desc"><?= esc($app['sub']) ?></div>
    </a>
  <?php endforeach; ?>
</div>

<div id="portalEmptyState" class="d-none text-center py-5 glass-panel rounded-4 mx-auto" style="max-width:420px">
  <div class="fw-bold mb-1">Aplikasi tidak ditemukan</div>
  <div class="small text-muted mb-3">Coba kata kunci lain atau reset filter di Dock bawah.</div>
  <button type="button" onclick="simResetPortalFilter()" class="btn-sim btn-sim-outline btn-sim-sm">Reset Filter</button>
</div>

<!-- Floating Glossy macOS Dock -->
<div class="sim-floating-dock-wrap">
  <div class="sim-floating-dock">
    <?php foreach (array_slice($apps, 0, 4) as $dockApp): ?>
      <a href="<?= $dockApp['url'] ?>" class="sim-squircle sim-dock-item <?= esc($dockApp['sq']) ?>" data-load-msg="<?= esc($dockApp['load']) ?>">
        <span class="sim-dock-tooltip"><?= esc($dockApp['title']) ?></span>
        <i class="bi <?= esc($dockApp['icon']) ?>"></i>
      </a>
    <?php endforeach; ?>
    <div class="sim-dock-divider"></div>
    <a href="<?= site_url('presensi/izin-ortu') ?>" target="_blank" class="sim-squircle sim-dock-item sq-kartu">
      <span class="sim-dock-tooltip">Portal Izin Ortu</span>
      <i class="bi bi-envelope-paper-heart-fill"></i>
    </a>
    <button type="button" onclick="simResetPortalFilter()" class="sim-squircle sim-dock-item sq-slate border-0">
      <span class="sim-dock-tooltip">Reset Filter</span>
      <i class="bi bi-arrow-counterclockwise"></i>
    </button>
  </div>
</div>
<?= $this->endSection() ?>
