<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- 4 KPI Cards (Hover Lift Up) -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="sim-kpi-card">
      <div>
        <div class="sim-kpi-label">Siswa Aktif</div>
        <div class="sim-kpi-value"><?= number_format((int) ($stats['total_siswa'] ?? 0)) ?></div>
        <div class="sim-kpi-sub">TA <?= esc($activeTa['nama'] ?? '2026/2027') ?></div>
      </div>
      <div class="sim-kpi-icon sim-well-indigo"><i class="bi bi-people-fill"></i></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="sim-kpi-card">
      <div>
        <div class="sim-kpi-label">Hadir Hari Ini</div>
        <div class="sim-kpi-value"><?= number_format((int) ($stats['hadir_hari_ini'] ?? 0)) ?></div>
        <div class="sim-kpi-sub">Scan gerbang &amp; izin</div>
      </div>
      <div class="sim-kpi-icon sim-well-emerald"><i class="bi bi-qr-code-scan"></i></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="sim-kpi-card">
      <div>
        <div class="sim-kpi-label">Antrean Validasi</div>
        <div class="sim-kpi-value"><?= (int) ($stats['pending_lapor'] ?? 0) + (int) ($stats['pending_izin'] ?? 0) ?></div>
        <div class="sim-kpi-sub">Lapor: <?= (int) ($stats['pending_lapor'] ?? 0) ?> • Izin: <?= (int) ($stats['pending_izin'] ?? 0) ?></div>
      </div>
      <div class="sim-kpi-icon sim-well-amber"><i class="bi bi-hourglass-split"></i></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="sim-kpi-card">
      <div>
        <div class="sim-kpi-label">WA Outbox</div>
        <div class="sim-kpi-value"><?= (int) ($stats['wa_pending'] ?? 0) ?></div>
        <div class="sim-kpi-sub">Antre • <?= (int) ($stats['wa_sent'] ?? 0) ?> terkirim</div>
      </div>
      <div class="sim-kpi-icon sim-well-rose"><i class="bi bi-whatsapp"></i></div>
    </div>
  </div>
</div>

<!-- 6 Quick Module Cards (Hover Lift Up + Shadow) -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h2 class="fw-bold mb-0" style="font-size:1rem">Akses Cepat Modul Ekosistem</h2>
    <div class="text-muted small">Pilih modul sesuai tugas Anda — seluruh transaksi bermuara otomatis ke Portal SPMI</div>
  </div>
  <div class="sim-btn-cluster">
    <a href="<?= site_url('presensi/scan') ?>" class="btn-sim btn-soft-emerald btn-sim-sm"><i class="bi bi-qr-code-scan"></i> Kios Scan</a>
    <a href="<?= site_url('lapor') ?>" class="btn-sim btn-soft-rose btn-sim-sm"><i class="bi bi-flag"></i> Lapor Guru</a>
    <a href="<?= site_url('spmi') ?>" class="btn-sim btn-sim-primary btn-sim-sm"><i class="bi bi-bar-chart-line"></i> Portal SPMI</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6 col-xl-4">
    <a href="<?= site_url('master/siswa') ?>" class="sim-module-card">
      <div class="sim-kpi-icon sim-well-indigo"><i class="bi bi-database-fill"></i></div>
      <div>
        <div class="fw-bold mb-1">Master Data, SSO &amp; Kartu CR80</div>
        <div class="text-muted small">TA, Jurusan, Guru, Rombel (Wali Kelas), Siswa (Guru Wali), Import CSV Dapodik &amp; cetak kartu Barcode+QR.</div>
      </div>
    </a>
  </div>
  <div class="col-md-6 col-xl-4">
    <a href="<?= site_url('presensi/scan') ?>" class="sim-module-card">
      <div class="sim-kpi-icon sim-well-emerald"><i class="bi bi-upc-scan"></i></div>
      <div>
        <div class="fw-bold mb-1">E-Presensi &amp; Portal Izin Ortu</div>
        <div class="text-muted small">Kios Scan USB/Kamera (&lt;100 ms), antrean WA orang tua, Portal Izin publik tanpa login, &amp; rekap multi-peran.</div>
      </div>
    </a>
  </div>
  <div class="col-md-6 col-xl-4">
    <a href="<?= site_url('lapor') ?>" class="sim-module-card">
      <div class="sim-kpi-icon sim-well-rose"><i class="bi bi-phone-vibrate-fill"></i></div>
      <div>
        <div class="fw-bold mb-1">Portal Lapor Guru (Mobile-First)</div>
        <div class="text-muted small">Gerbang khusus HP bagi semua guru; pelanggaran berat langsung kirim WA ke Wali Kelas, Guru Wali &amp; BK.</div>
      </div>
    </a>
  </div>
  <div class="col-md-6 col-xl-4">
    <a href="<?= site_url('bk/validasi') ?>" class="sim-module-card">
      <div class="sim-kpi-icon sim-well-amber"><i class="bi bi-patch-check-fill"></i></div>
      <div>
        <div class="fw-bold mb-1">Validasi Berjenjang &amp; E-BK</div>
        <div class="text-muted small">Validasi dengan catatan audit wajib, ambang poin 25/50/75+, konseling privat BK, Surat Panggilan PDF &amp; Prestasi.</div>
      </div>
    </a>
  </div>
  <div class="col-md-6 col-xl-4">
    <a href="<?= site_url('sarpras') ?>" class="sim-module-card">
      <div class="sim-kpi-icon sim-well-slate"><i class="bi bi-tools"></i></div>
      <div>
        <div class="fw-bold mb-1">Sarpras Bengkel &amp; Perpustakaan</div>
        <div class="text-muted small">Sirkulasi double-scan Kartu Warga + barcode aset/buku, cetak stiker, kondisi kembali &amp; log maintenance.</div>
      </div>
    </a>
  </div>
  <div class="col-md-6 col-xl-4">
    <a href="<?= site_url('siakad') ?>" class="sim-module-card">
      <div class="sim-kpi-icon sim-well-indigo"><i class="bi bi-mortarboard-fill"></i></div>
      <div>
        <div class="fw-bold mb-1">SIAKAD, Jurnal &amp; Muara SPMI</div>
        <div class="text-muted small">Jadwal anti-bentrok, jurnal terintegrasi gerbang (deteksi Bolos Jam), supervisi, siklus PPEPP &amp; Mode Asesor.</div>
      </div>
    </a>
  </div>
</div>

<!-- Live Activity Preview -->
<div class="row g-3">
  <div class="col-lg-7">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h3 class="sim-card-title"><i class="bi bi-clock-history text-primary"></i> Aktivitas Presensi Gerbang Terbaru</h3>
        <a href="<?= site_url('presensi/rekap') ?>" class="btn-sim btn-soft-indigo btn-sim-sm">Lihat Rekap <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="sim-table-wrap">
        <table class="sim-table">
          <thead>
            <tr>
              <th>Siswa</th>
              <th>Kelas</th>
              <th>Tanggal</th>
              <th>Jam Masuk</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (($recentScan ?? []) as $row): ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= esc($row['nama_siswa']) ?></div>
                  <div class="font-mono-code text-muted"><?= esc($row['nis']) ?></div>
                </td>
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
  </div>

  <div class="col-lg-5">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h3 class="sim-card-title"><i class="bi bi-whatsapp text-success"></i> Antrean WhatsApp Terbaru</h3>
        <a href="<?= site_url('wa') ?>" class="btn-sim btn-soft-emerald btn-sim-sm">Kelola Outbox</a>
      </div>
      <div class="sim-card-body d-flex flex-column gap-3">
        <?php foreach (($recentWa ?? []) as $w): ?>
          <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
              <div class="fw-semibold small"><?= esc($w['nama_penerima'] ?: $w['tujuan']) ?></div>
              <span class="sim-badge <?= sim_badge_class((string) $w['status']) ?>"><?= esc($w['status']) ?></span>
            </div>
            <div class="small text-muted"><?= esc($w['pesan']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
