<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$can      = static fn (string $perm): bool => isset($auth) ? $auth->can($perm, $authUser) : false;
$roleCode = (string) ($authUser['role'] ?? 'guru');
$roleLbl  = sim_role_label($roleCode);
$hour     = (int) date('H');
$greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 19 ? 'Selamat Sore' : 'Selamat Malam'));

// Build role-filtered App Launcher tiles with contextual copy per role
$apps = [];

if ($can('siakad.guru') || $can('siakad.manage')) {
    $isWakaView = $can('siakad.manage');
    $apps[] = [
        'title' => 'SIAKAD & Kurikulum',
        'icon'  => 'bi-mortarboard-fill',
        'cls'   => 'mod-navy',
        'url'   => site_url('siakad'),
        'badge' => $isWakaView && ($stats['pend_perangkat'] ?? 0) > 0 ? ($stats['pend_perangkat'] . ' perlu validasi') : '',
        'bcls'  => 'sim-badge-amber',
        'desc'  => $isWakaView
            ? 'Dashboard Waka Kurikulum: monitoring KBM, penugasan inval, jadwal anti-bentrok, PKL, validasi perangkat & supervisi.'
            : 'Dashboard Guru: jadwal mengajar Anda hari ini, pengisian jurnal KBM terhubung gerbang, dan unggah perangkat ajar.',
        'foot'  => $isWakaView ? 'Buka Dashboard Waka' : 'Buka Dashboard Guru',
        'load'  => 'Membuka SIAKAD & Kurikulum...',
    ];
}

if ($can('presensi.scan') || $can('presensi.rekap')) {
    $pUrl = $can('presensi.scan') ? site_url('presensi/scan') : site_url('presensi/rekap');
    $apps[] = [
        'title' => 'E-Presensi & WA',
        'icon'  => 'bi-qr-code-scan',
        'cls'   => 'mod-emerald',
        'url'   => $pUrl,
        'badge' => ($stats['pending_izin'] ?? 0) > 0 ? ($stats['pending_izin'] . ' izin pending') : '',
        'bcls'  => 'sim-badge-amber',
        'desc'  => $can('presensi.scan')
            ? 'Kios scan kartu warga (<100 ms), tutup Alfa harian, antrean WA orang tua, dan rekap kehadiran.'
            : 'Rekap kehadiran siswa sesuai kelas/dampingan Anda, jejak audit koreksi, dan validasi izin orang tua.',
        'foot'  => $can('presensi.scan') ? 'Buka Kios & Rekap' : 'Buka Rekap Kehadiran',
        'load'  => 'Membuka E-Presensi & WA...',
    ];
}

if ($can('bk.validate') || $can('bk.manage') || $can('bk.konseling_private')) {
    $bUrl = $can('bk.konseling_private') ? site_url('bk/konseling') : ($can('bk.manage') ? site_url('bk') : site_url('bk/validasi'));
    $apps[] = [
        'title' => 'Bimbingan Konseling (E-BK)',
        'icon'  => 'bi-heart-pulse-fill',
        'cls'   => 'mod-amber',
        'url'   => $bUrl,
        'badge' => ($stats['pending_lapor'] ?? 0) > 0 ? ($stats['pending_lapor'] . ' laporan baru') : '',
        'bcls'  => 'sim-badge-rose',
        'desc'  => $can('bk.konseling_private')
            ? 'Ruang konseling psikologis privat khusus Guru BK, validasi berjenjang, ambang poin 25/50/75+, Surat PDF & prestasi.'
            : 'Validasi laporan pelanggaran beraudit SPMI, pantauan ambang poin pembinaan, Surat Panggilan PDF & galeri prestasi.',
        'foot'  => $can('bk.konseling_private') ? 'Buka Ruang Privat BK' : 'Buka Dashboard E-BK',
        'load'  => 'Membuka Bimbingan Konseling...',
    ];
}

if ($can('lapor.submit')) {
    $apps[] = [
        'title' => 'Portal Lapor Guru',
        'icon'  => 'bi-flag-fill',
        'cls'   => 'mod-rose',
        'url'   => site_url('lapor'),
        'badge' => '',
        'bcls'  => '',
        'desc'  => 'Formulir pelaporan cepat ramah HP bagi guru. Kategori berat otomatis mengantrekan notifikasi WA ke Wali Kelas & BK.',
        'foot'  => 'Buka Formulir Lapor',
        'load'  => 'Membuka Portal Lapor Guru...',
    ];
}

if ($can('perpus.manage')) {
    $apps[] = [
        'title' => 'Perpustakaan Sekolah',
        'icon'  => 'bi-book-half',
        'cls'   => 'mod-teal',
        'url'   => site_url('perpus'),
        'badge' => '',
        'bcls'  => '',
        'desc'  => 'Sirkulasi peminjaman & pengembalian buku metode double-scan Kartu Warga + barcode buku, katalog & stiker.',
        'foot'  => 'Buka Perpustakaan',
        'load'  => 'Membuka Perpustakaan Sekolah...',
    ];
}

if ($can('sarpras.manage')) {
    $apps[] = [
        'title' => 'Sarpras Bengkel & Alat',
        'icon'  => 'bi-tools',
        'cls'   => 'mod-slate',
        'url'   => site_url('sarpras'),
        'badge' => ($stats['pinjam_aktif'] ?? 0) > 0 ? ($stats['pinjam_aktif'] . ' aktif') : '',
        'bcls'  => 'sim-badge-indigo',
        'desc'  => 'Sirkulasi alat praktik bengkel (TKJ/RPL/TKR/Kuliner), cek kondisi pengembalian, log pemeliharaan & stiker barcode.',
        'foot'  => 'Buka Sarpras Bengkel',
        'load'  => 'Membuka Sarpras Bengkel...',
    ];
}

if ($can('master.manage') || $can('kartu.print')) {
    $mUrl = $can('master.manage') ? site_url('master/siswa') : site_url('kartu');
    $apps[] = [
        'title' => 'Master Data & Kartu CR80',
        'icon'  => 'bi-database-fill',
        'cls'   => 'mod-indigo',
        'url'   => $mUrl,
        'badge' => '',
        'bcls'  => '',
        'desc'  => $can('master.manage')
            ? 'Tahun Ajaran, Jurusan, Guru/Staf, Rombel (Wali Kelas), Siswa (Guru Wali), Import CSV Dapodik, Akun SSO & Cetak Kartu.'
            : 'Studio cetak Kartu Warga CR80 (85,6 × 53,98 mm) Siswa, Guru & Staf dengan Barcode Code-128 dan QR ISO.',
        'foot'  => $can('master.manage') ? 'Kelola Master Data' : 'Buka Studio Kartu',
        'load'  => 'Membuka Master Data & Kartu...',
    ];
}

if ($can('spmi.view')) {
    $sUrl = $can('spmi.manage') ? site_url('spmi') : site_url('spmi/asesor');
    $apps[] = [
        'title' => 'Portal SPMI (PPEPP)',
        'icon'  => 'bi-bar-chart-line-fill',
        'cls'   => 'mod-gold',
        'url'   => $sUrl,
        'badge' => ($stats['rtl_pending'] ?? 0) > 0 ? ($stats['rtl_pending'] . ' RTL tunggu') : '',
        'bcls'  => 'sim-badge-indigo',
        'desc'  => 'Muara mutu sekolah berbasis Auto-Link live query BAN-PDM, dokumen KSP/SK/SOP, Audit Mutu Internal & Mode Asesor.',
        'foot'  => 'Buka Portal SPMI',
        'load'  => 'Membuka Portal SPMI...',
    ];
}
?>

<!-- Institutional Role Greeting Hero -->
<section class="sim-portal-hero">
  <div class="sim-portal-hero-left">
    <img src="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>" alt="Logo SMKN 1 Masbagik" class="sim-portal-emblem">
    <div class="min-w-0">
      <h1 class="sim-portal-greeting"><?= esc($greeting) ?>, <?= esc($authUser['nama_lengkap'] ?? 'Pengguna') ?></h1>
      <div class="sim-portal-meta">
        <span class="sim-badge sim-badge-indigo"><?= esc($roleLbl) ?></span>
        <span>•</span>
        <span>TA <?= esc($activeTa['nama'] ?? '2026/2027') ?> (<?= esc($activeTa['semester'] ?? 'Ganjil') ?>)</span>
        <span>•</span>
        <span><?= count($apps) ?> aplikasi aktif untuk akun Anda</span>
      </div>
    </div>
  </div>

  <div class="sim-portal-stats-strip">
    <?php if ($roleCode === 'waka_kurikulum'): ?>
      <div class="sim-mini-stat">
        <div class="sim-mini-stat-label">Jadwal Hari Ini</div>
        <div class="sim-mini-stat-val"><?= (int) ($stats['jadwal_today'] ?? 0) ?> Kelas</div>
      </div>
      <div class="sim-mini-stat">
        <div class="sim-mini-stat-label">Jurnal Terisi</div>
        <div class="sim-mini-stat-val text-success"><?= (int) ($stats['jurnal_today'] ?? 0) ?></div>
      </div>
      <div class="sim-mini-stat">
        <div class="sim-mini-stat-label">Perangkat Pending</div>
        <div class="sim-mini-stat-val text-warning"><?= (int) ($stats['pend_perangkat'] ?? 0) ?></div>
      </div>
    <?php elseif ($roleCode === 'guru'): ?>
      <div class="sim-mini-stat">
        <div class="sim-mini-stat-label">Jadwal Saya</div>
        <div class="sim-mini-stat-val"><?= (int) ($stats['my_jadwal'] ?? 0) ?> Sesi</div>
      </div>
      <div class="sim-mini-stat">
        <div class="sim-mini-stat-label">Izin Menunggu</div>
        <div class="sim-mini-stat-val text-warning"><?= (int) ($stats['pending_izin'] ?? 0) ?></div>
      </div>
    <?php else: ?>
      <div class="sim-mini-stat">
        <div class="sim-mini-stat-label">Hadir Hari Ini</div>
        <div class="sim-mini-stat-val text-success"><?= (int) ($stats['hadir_hari_ini'] ?? 0) ?> / <?= (int) ($stats['total_siswa'] ?? 0) ?></div>
      </div>
      <div class="sim-mini-stat">
        <div class="sim-mini-stat-label">Antrean Validasi</div>
        <div class="sim-mini-stat-val text-warning"><?= (int) ($stats['pending_lapor'] ?? 0) + (int) ($stats['pending_izin'] ?? 0) ?></div>
      </div>
      <div class="sim-mini-stat">
        <div class="sim-mini-stat-label">WA Outbox</div>
        <div class="sim-mini-stat-val"><?= (int) ($stats['wa_pending'] ?? 0) ?> antre</div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- App Launcher Grid -->
<div class="sim-launcher-heading">
  <div>
    <h2>Daftar Aplikasi Layanan Sekolah</h2>
    <div class="text-muted small">Klik salah satu ikon aplikasi untuk masuk ke ruang kerja khusus modul tersebut.</div>
  </div>
  <a href="<?= site_url('presensi/izin-ortu') ?>" target="_blank" class="btn-sim btn-soft-emerald btn-sim-sm">
    <i class="bi bi-envelope-paper-heart"></i> Portal Izin Orang Tua (Publik)
  </a>
</div>

<div class="sim-launcher-grid">
  <?php foreach ($apps as $idx => $app): ?>
    <a href="<?= $app['url'] ?>" class="sim-app-tile" style="animation-delay: <?= $idx * 45 ?>ms" data-load-msg="<?= esc($app['load']) ?>">
      <div>
        <div class="sim-app-tile-top">
          <div class="sim-app-icon <?= esc($app['cls']) ?>">
            <i class="bi <?= esc($app['icon']) ?>"></i>
          </div>
          <?php if ($app['badge'] !== ''): ?>
            <span class="sim-badge <?= esc($app['bcls']) ?>"><?= esc($app['badge']) ?></span>
          <?php endif; ?>
        </div>
        <div class="sim-app-title"><?= esc($app['title']) ?></div>
        <div class="sim-app-desc"><?= esc($app['desc']) ?></div>
      </div>
      <div class="sim-app-foot">
        <span><?= esc($app['foot']) ?></span>
        <i class="bi bi-arrow-right"></i>
      </div>
    </a>
  <?php endforeach; ?>
</div>

<?php if ($can('presensi.rekap') && ! empty($recentScan)): ?>
<div class="sim-card">
  <div class="sim-card-header">
    <h3 class="sim-card-title"><i class="bi bi-clock-history text-primary"></i> Ringkasan Presensi Gerbang Terbaru</h3>
    <a href="<?= site_url('presensi/rekap') ?>" class="btn-sim btn-soft-indigo btn-sim-sm" data-load-msg="Membuka Rekap E-Presensi...">Buka E-Presensi →</a>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table">
      <thead><tr><th>Siswa</th><th>Kelas</th><th>Tanggal</th><th>Jam Masuk</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($recentScan as $row): ?>
          <tr>
            <td><span class="fw-semibold"><?= esc($row['nama_siswa']) ?></span> <span class="font-mono-code text-muted ms-1"><?= esc($row['nis']) ?></span></td>
            <td><?= esc($row['nama_rombel'] ?? '-') ?></td>
            <td class="font-mono-code"><?= esc($row['tanggal']) ?></td>
            <td class="font-mono-code"><?= esc($row['jam_masuk'] ?? '-') ?></td>
            <td><span class="sim-badge <?= sim_badge_class((string) $row['status']) ?>"><?= esc($row['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
