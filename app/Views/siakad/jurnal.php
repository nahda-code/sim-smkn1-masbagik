<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="sim-card">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-journal-text text-primary"></i> Isi Jurnal Mengajar &amp; Presensi Mapel</h2>
        <form method="get" class="d-flex gap-2 m-0">
          <select name="jadwal" onchange="this.form.submit()" class="form-select form-select-sm" style="width:auto">
            <?php foreach (($jadwals ?? []) as $j): ?>
              <option value="<?= (int) $j['id'] ?>" <?= (int) $j['id'] === (int) ($selectedJadwal['id'] ?? 0) ? 'selected' : '' ?>>
                <?= esc($j['nama_rombel'] . ' • ' . $j['nama_mapel']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <input type="date" name="tanggal" value="<?= esc($tanggal) ?>" onchange="this.form.submit()" class="form-control form-control-sm" style="width:auto">
        </form>
      </div>
      <div class="sim-card-body">
        <?php if ($selectedJadwal): ?>
          <form action="<?= site_url('siakad/jurnal/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id_jadwal" value="<?= (int) $selectedJadwal['id'] ?>">
            <input type="hidden" name="tanggal" value="<?= esc($tanggal) ?>">
            <div class="mb-3">
              <label class="form-label">Materi ATP / Kompetensi Diajarkan</label>
              <input type="text" name="materi_atp" class="form-control" value="<?= esc((string) ($existingJurnal['materi_atp'] ?? '')) ?>" placeholder="Contoh: Konfigurasi DHCP Server & NAT MikroTik" required>
            </div>
            <div class="row g-2 mb-3">
              <div class="col-md-7"><label class="form-label">Catatan KBM (Opsional)</label><input type="text" name="catatan_kbm" class="form-control" value="<?= esc((string) ($existingJurnal['catatan_kbm'] ?? '')) ?>" placeholder="Ringkasan capaian kelas..."></div>
              <div class="col-md-5"><label class="form-label">Foto KBM (Opsional)</label><input type="file" name="foto_kbm" accept="image/*" class="form-control"></div>
            </div>

            <div class="fw-bold small mb-2 text-primary"><i class="bi bi-qr-code-scan me-1"></i>Presensi Kelas (Ditarik Otomatis dari Scan Gerbang <?= esc($tanggal) ?>)</div>
            <div class="sim-table-wrap mb-3 border rounded-3">
              <table class="sim-table">
                <thead><tr><th>Siswa</th><th>Scan Gerbang</th><th>Kehadiran Mapel</th><th>Lapor Bolos</th></tr></thead>
                <tbody>
                  <?php foreach (($studentsWithGate ?? []) as $item):
                    $s = $item['siswa'];
                    $g = $item['gate'];
                    $sv = $item['saved'] ?? null;
                    $def = $sv ? (string) $sv['status_mapel'] : ($g ? ($g['status'] === 'Terlambat' ? 'Hadir' : $g['status']) : 'Alfa');
                  ?>
                    <tr>
                      <td class="fw-semibold"><?= esc($s['nama']) ?></td>
                      <td>
                        <?php if ($g): ?>
                          <span class="sim-badge <?= sim_badge_class((string) $g['status']) ?>"><?= esc($g['status']) ?> <?= esc($g['jam_masuk'] ?? '') ?></span>
                        <?php else: ?>
                          <span class="sim-badge sim-badge-slate">Belum Scan</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <select name="status_mapel[<?= (int) $s['id'] ?>]" class="form-select form-select-sm">
                          <?php foreach (['Hadir','Sakit','Izin','Alfa','Bolos Jam'] as $opt): ?>
                            <option value="<?= $opt ?>" <?= $def === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                          <?php endforeach; ?>
                        </select>
                      </td>
                      <td>
                        <label class="form-check small m-0">
                          <input class="form-check-input" type="checkbox" name="send_to_bk[<?= (int) $s['id'] ?>]" value="1" <?= ! empty($sv['forwarded_to_bk']) ? 'checked' : '' ?>> Kirim E-BK
                        </label>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <button type="submit" class="btn-sim btn-sim-primary btn-sim-lg w-100"><i class="bi bi-check2-circle"></i> <?= ! empty($existingJurnal) ? 'Perbarui Jurnal Mengajar' : 'Simpan Jurnal Mengajar' ?></button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="sim-card h-100">
      <div class="sim-card-header"><h3 class="sim-card-title"><i class="bi bi-clock-history text-success"></i> Riwayat Jurnal Mengajar</h3></div>
      <div class="sim-card-body d-flex flex-column gap-2">
        <?php foreach (($recentJurnals ?? []) as $jr): ?>
          <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0">
            <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
              <span class="fw-bold small"><?= esc($jr['nama_rombel']) ?> — <?= esc($jr['nama_mapel']) ?></span>
              <div class="d-flex align-items-center gap-1 flex-shrink-0">
                <span class="font-mono-code small text-muted"><?= esc($jr['tanggal']) ?></span>
                <a href="<?= site_url('siakad/jurnal?jadwal=' . (int) $jr['id_jadwal'] . '&tanggal=' . urlencode((string) $jr['tanggal'])) ?>" class="btn-icon-sm btn-soft-amber" title="Muat & Edit Jurnal Ini"><i class="bi bi-pencil-square"></i></a>
              </div>
            </div>
            <div class="small"><?= esc($jr['materi_atp']) ?></div>
            <div class="small text-muted mt-1">Guru: <?= esc($jr['nama_guru']) ?><?= (int) $jr['is_inval'] === 1 ? ' <span class="sim-badge sim-badge-amber">Inval</span>' : '' ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
