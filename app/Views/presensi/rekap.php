<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card mb-3">
  <div class="sim-card-body py-3">
    <form method="get" class="sim-toolbar">
      <input type="hidden" name="tab" value="<?= esc($tab) ?>">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="d-flex align-items-center gap-1 small fw-semibold">Dari: <input type="date" name="from" value="<?= esc($from) ?>" class="form-control form-control-sm" style="width:auto"></div>
        <div class="d-flex align-items-center gap-1 small fw-semibold">s.d: <input type="date" name="to" value="<?= esc($to) ?>" class="form-control form-control-sm" style="width:auto"></div>
        <?php if ($scopeLocked ?? false): ?>
          <span class="sim-badge sim-badge-indigo"><i class="bi bi-lock-fill"></i> Terkunci Otomatis ke Kelas/Siswa Dampingan Anda</span>
        <?php else: ?>
          <select name="rombel" class="form-select form-select-sm" style="width:auto">
            <option value="0">Semua Rombel</option>
            <?php foreach (($rombels ?? []) as $rb): ?>
              <option value="<?= (int) $rb['id'] ?>" <?= (int) $rb['id'] === (int) ($rombelFilter ?? 0) ? 'selected' : '' ?>><?= esc($rb['nama_rombel']) ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
        <button type="submit" class="btn-sim btn-sim-primary btn-sim-sm"><i class="bi bi-funnel"></i> Terapkan</button>
      </div>

      <div class="sim-segmented">
        <?php $qBase = ['from' => $from, 'to' => $to, 'rombel' => (int) $rombelFilter]; ?>
        <a href="<?= site_url('presensi/rekap?' . http_build_query($qBase + ['tab' => 'rekap'])) ?>" class="sim-seg-btn <?= $tab === 'rekap' ? 'active' : '' ?>"><i class="bi bi-table"></i> Rekap Siswa</a>
        <a href="<?= site_url('presensi/rekap?' . http_build_query($qBase + ['tab' => 'log'])) ?>" class="sim-seg-btn <?= $tab === 'log' ? 'active' : '' ?>"><i class="bi bi-clock-history"></i> Log Harian &amp; Audit</a>
        <a href="<?= site_url('presensi/rekap?' . http_build_query($qBase + ['tab' => 'izin'])) ?>" class="sim-seg-btn <?= $tab === 'izin' ? 'active' : '' ?>"><i class="bi bi-envelope-check"></i> Validasi Izin</a>
      </div>
    </form>
  </div>
</div>

<?php if ($tab === 'rekap'): ?>
  <div class="sim-card">
    <div class="sim-card-header">
      <h2 class="sim-card-title"><i class="bi bi-bar-chart-steps text-primary"></i> Rekap Kehadiran Siswa (<?= esc($from) ?> s.d <?= esc($to) ?>)</h2>
      <button type="button" class="btn-sim btn-soft-amber btn-sim-sm" data-bs-toggle="modal" data-bs-target="#modalKoreksi"><i class="bi bi-pencil-square"></i> Koreksi Manual Beraudit</button>
    </div>
    <div class="sim-table-wrap">
      <table class="sim-table" data-sim-dt>
        <thead><tr><th>Siswa</th><th>Kelas</th><th class="text-center">H</th><th class="text-center">T</th><th class="text-center">S</th><th class="text-center">I</th><th class="text-center">A</th><th class="text-end">% Hadir</th></tr></thead>
        <tbody>
          <?php foreach (($rekapRows ?? []) as $r): ?>
            <tr>
              <td><div class="fw-semibold"><?= esc($r['nama']) ?></div><div class="font-mono-code text-muted"><?= esc($r['nis']) ?></div></td>
              <td><?= esc($r['nama_rombel'] ?? '-') ?></td>
              <td class="text-center fw-bold text-success"><?= (int) $r['H'] ?></td>
              <td class="text-center fw-bold text-warning"><?= (int) $r['T'] ?></td>
              <td class="text-center"><?= (int) $r['S'] ?></td>
              <td class="text-center"><?= (int) $r['I'] ?></td>
              <td class="text-center fw-bold text-danger"><?= (int) $r['A'] ?></td>
              <td class="text-end"><span class="sim-badge <?= $r['pct'] >= 90 ? 'sim-badge-emerald' : 'sim-badge-amber' ?>"><?= number_format((float) $r['pct'], 1) ?>%</span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php elseif ($tab === 'log'): ?>
  <div class="sim-card mb-3">
    <div class="sim-card-header"><h2 class="sim-card-title"><i class="bi bi-clock-history text-primary"></i> Log Harian Presensi</h2></div>
    <div class="sim-table-wrap">
      <table class="sim-table" data-sim-dt>
        <thead><tr><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Masuk</th><th>Pulang</th><th>Metode</th><th>Status</th><th class="text-end" data-nosort="1">Edit</th></tr></thead>
        <tbody>
          <?php foreach (($logs ?? []) as $l): ?>
            <tr>
              <td class="font-mono-code"><?= esc($l['tanggal']) ?></td>
              <td class="fw-semibold"><?= esc($l['nama']) ?></td>
              <td><?= esc($l['nama_rombel'] ?? '-') ?></td>
              <td class="font-mono-code"><?= esc($l['jam_masuk'] ?? '-') ?></td>
              <td class="font-mono-code"><?= esc($l['jam_pulang'] ?? '-') ?></td>
              <td><span class="sim-badge sim-badge-slate"><?= esc($l['metode_scan']) ?></span></td>
              <td><span class="sim-badge <?= sim_badge_class((string) $l['status']) ?>"><?= esc($l['status']) ?></span></td>
              <td class="text-end">
                <button type="button" class="btn-icon-sm btn-soft-amber" title="Koreksi / Edit Status Beraudit"
                  data-sim-edit="#modalKoreksi" data-sim-title="Edit Presensi Beraudit — <?= esc($l['nama']) ?>"
                  data-sim-values="<?= esc(json_encode(['id_siswa' => (int) $l['id_siswa'], 'tanggal' => $l['tanggal'], 'status' => $l['status']]), 'attr') ?>">
                  <i class="bi bi-pencil-square"></i>
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="sim-card">
    <div class="sim-card-header"><h3 class="sim-card-title"><i class="bi bi-journal-check text-warning"></i> Jejak Audit Edit &amp; Validasi (SPMI)</h3></div>
    <div class="sim-table-wrap">
      <table class="sim-table">
        <thead><tr><th>Waktu</th><th>Siswa</th><th>Tgl</th><th>Aksi</th><th>Perubahan</th><th>Alasan</th><th>Pelaku</th></tr></thead>
        <tbody>
          <?php foreach (($auditLogs ?? []) as $al): ?>
            <tr>
              <td class="font-mono-code small"><?= esc($al['created_at']) ?></td>
              <td class="fw-semibold"><?= esc($al['nama_siswa']) ?></td>
              <td class="font-mono-code"><?= esc($al['tanggal']) ?></td>
              <td><span class="sim-badge sim-badge-indigo"><?= esc($al['aksi']) ?></span></td>
              <td><code><?= esc($al['nilai_lama']) ?></code> → <code><?= esc($al['nilai_baru']) ?></code></td>
              <td><?= esc($al['alasan']) ?></td>
              <td><?= esc($al['actor_nama'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php else: ?>
  <div class="sim-card">
    <div class="sim-card-header"><h2 class="sim-card-title"><i class="bi bi-envelope-check text-success"></i> Antrean Validasi Izin / Sakit Orang Tua</h2></div>
    <div class="sim-table-wrap">
      <table class="sim-table" data-sim-dt>
        <thead><tr><th>Siswa</th><th>Jenis &amp; Tanggal</th><th>Alasan &amp; Surat</th><th>Status</th><th class="text-end" data-nosort="1">Validasi Wali Kelas</th></tr></thead>
        <tbody>
          <?php foreach (($izinList ?? []) as $iz): ?>
            <tr>
              <td><div class="fw-semibold"><?= esc($iz['nama_siswa']) ?></div><div class="small text-muted"><?= esc($iz['nama_rombel'] ?? '-') ?></div></td>
              <td>
                <span class="sim-badge <?= $iz['jenis'] === 'Sakit' ? 'sim-badge-amber' : 'sim-badge-indigo' ?>"><?= esc($iz['jenis']) ?></span>
                <div class="font-mono-code small mt-1"><?= esc($iz['tanggal_mulai']) ?> s.d <?= esc($iz['tanggal_selesai']) ?></div>
              </td>
              <td>
                <div><?= esc($iz['alasan']) ?></div>
                <?php if (! empty($iz['file_surat'])): ?>
                  <a href="<?= site_url('files/' . $iz['file_surat']) ?>" target="_blank" class="btn-sim btn-soft-slate btn-sim-sm mt-1"><i class="bi bi-paperclip"></i> Lihat Foto Surat</a>
                <?php endif; ?>
              </td>
              <td><span class="sim-badge <?= sim_badge_class((string) $iz['status']) ?>"><?= esc($iz['status']) ?></span></td>
              <td class="text-end">
                <?php if ($iz['status'] === 'pending' && ($canValidateIzin ?? false)): ?>
                  <div class="sim-btn-cluster justify-content-end">
                    <form action="<?= site_url('presensi/izin/validate/' . (int) $iz['id']) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="decision" value="disetujui">
                      <input type="hidden" name="catatan_validasi" value="Disetujui Wali Kelas">
                      <button class="btn-sim btn-soft-emerald btn-sim-sm"><i class="bi bi-check-lg"></i> Setujui</button>
                    </form>
                    <form action="<?= site_url('presensi/izin/validate/' . (int) $iz['id']) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="decision" value="ditolak">
                      <input type="hidden" name="catatan_validasi" value="Surat tidak lengkap">
                      <button class="btn-sim btn-soft-rose btn-sim-sm"><i class="bi bi-x-lg"></i> Tolak</button>
                    </form>
                  </div>
                <?php else: ?>
                  <span class="small text-muted"><?= esc($iz['catatan_validasi'] ?: '—') ?></span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<!-- Modal Koreksi Manual -->
<div class="modal fade" id="modalKoreksi" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('presensi/koreksi') ?>" method="post">
    <?= csrf_field() ?>
    <div class="modal-header"><h5 class="modal-title fw-bold">Koreksi Manual Presensi (Teraudit)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3">
        <label class="form-label">Siswa</label>
        <select name="id_siswa" class="form-select" required>
          <?php foreach (($rekapRows ?? []) as $s): ?><option value="<?= (int) $s['id'] ?>"><?= esc($s['nama'] . ' (' . ($s['nama_rombel'] ?? '-') . ')') ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="row g-2 mb-3">
        <div class="col-6"><label class="form-label">Tanggal</label><input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="form-control" required></div>
        <div class="col-6"><label class="form-label">Status Baru</label><select name="status" class="form-select"><option>Hadir</option><option>Terlambat</option><option>Sakit</option><option>Izin</option><option>Alfa</option></select></div>
      </div>
      <div class="mb-2"><label class="form-label">Alasan Koreksi (Wajib Audit SPMI)</label><textarea name="alasan" class="form-control" rows="2" required placeholder="Contoh: Kartu tertinggal, dikonfirmasi piket gerbang."></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan Koreksi</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
