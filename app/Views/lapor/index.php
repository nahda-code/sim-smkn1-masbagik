<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="sim-card">
      <div class="sim-card-header">
        <div>
          <h2 class="sim-card-title"><i class="bi bi-flag-fill text-danger"></i> Portal Lapor Guru (Mobile-First)</h2>
          <div class="text-muted small">Ringkas untuk HP — setiap laporan tervalidasi menjadi bukti iklim aman SPMI.</div>
        </div>
      </div>
      <div class="sim-card-body">
        <form action="<?= site_url('lapor/store') ?>" method="post" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">1. Scan Kartu / Cari Siswa (NIS atau Nama)</label>
            <div class="input-group mb-2">
              <span class="input-group-text bg-white"><i class="bi bi-upc-scan text-primary"></i></span>
              <input type="text" id="laporQuickNis" class="form-control font-mono-code" placeholder="Scan / ketik NIS (mis. 2026001)">
            </div>
            <select name="id_siswa" id="laporSiswaSel" class="form-select" required>
              <option value="">-- Pilih Siswa --</option>
              <?php foreach (($siswas ?? []) as $s): ?>
                <option value="<?= (int) $s['id'] ?>" data-nis="<?= esc($s['nis']) ?>"><?= esc($s['nis'] . ' — ' . $s['nama'] . ' (' . ($s['nama_rombel'] ?? '-') . ')') ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">2. Kategori &amp; Jenis Pelanggaran</label>
            <select name="id_master_pelanggaran" id="laporMasterSel" class="form-select" required>
              <option value="">-- Pilih Jenis Pelanggaran --</option>
              <?php foreach (($masters ?? []) as $m): ?>
                <option value="<?= (int) $m['id'] ?>" data-kat="<?= esc($m['kategori']) ?>">
                  [<?= strtoupper(esc($m['kategori'])) ?> • <?= (int) $m['poin'] ?>] <?= esc($m['nama_pelanggaran']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div id="alertBerat" class="d-none p-3 rounded-3 mb-3 small fw-semibold" style="background:#fff1f2;border:1px solid #fecdd3;color:#be123c">
            <i class="bi bi-exclamation-octagon-fill me-1"></i>
            <strong>Peringatan Kategori BERAT:</strong> Mengirim laporan ini akan <u>langsung mengantrekan WA otomatis</u> (mencantumkan nama Anda sebagai pelapor) kepada Wali Kelas, Guru Wali, dan Guru BK!
          </div>

          <div class="mb-3">
            <label class="form-label">3. Kronologi Objektif Kejadian</label>
            <textarea name="kronologi" rows="3" class="form-control" placeholder="Tuliskan lokasi, waktu, dan kronologi singkat secara objektif..." required></textarea>
          </div>

          <div class="mb-4">
            <label class="form-label">Foto Bukti Pendukung (Opsional — Kamera HP)</label>
            <input type="file" name="foto_bukti" accept="image/*" capture="environment" class="form-control">
          </div>

          <button type="submit" class="btn-sim btn-sim-rose btn-sim-lg w-100">
            <i class="bi bi-send-fill"></i> Kirim Laporan ke Antrean Validasi
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-clock-history text-primary"></i> Riwayat Laporan Saya</h2>
        <span class="sim-badge sim-badge-slate">Privasi: Hanya laporan milik Anda</span>
      </div>
      <div class="sim-table-wrap">
        <table class="sim-table" data-sim-dt>
          <thead><tr><th>Tanggal</th><th>Siswa</th><th>Pelanggaran</th><th>Status Validasi</th><th class="text-end" data-nosort="1">Edit</th></tr></thead>
          <tbody>
            <?php foreach (($myReports ?? []) as $r): ?>
              <tr>
                <td class="font-mono-code"><?= esc($r['tanggal']) ?></td>
                <td><div class="fw-semibold"><?= esc($r['nama_siswa']) ?></div><div class="small text-muted"><?= esc($r['nama_rombel'] ?? '-') ?></div></td>
                <td>
                  <span class="sim-badge <?= sim_badge_class((string) $r['kategori_snapshot']) ?>"><?= esc($r['kategori_snapshot']) ?> (<?= (int) $r['poin_snapshot'] ?>)</span>
                  <div class="small mt-1"><?= esc($r['nama_pelanggaran']) ?></div>
                </td>
                <td><span class="sim-badge <?= sim_badge_class((string) $r['status_validasi']) ?>"><?= esc($r['status_validasi']) ?></span></td>
                <td class="text-end">
                  <?php if ($r['status_validasi'] === 'pending'): ?>
                    <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Laporan Pending"
                      data-sim-edit="#modalEditLapor" data-sim-title="Edit Laporan Pelanggaran (Pending)"
                      data-sim-values="<?= esc(json_encode([
                          'id' => (int) $r['id'],
                          'id_siswa' => (int) $r['id_siswa'],
                          'id_master_pelanggaran' => (int) $r['id_master_pelanggaran'],
                          'kronologi' => $r['kronologi'],
                      ]), 'attr') ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                  <?php else: ?>
                    <span class="small text-muted">Terkunci</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Laporan Pending -->
<div class="modal fade" id="modalEditLapor" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('lapor/store') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Edit Laporan Pelanggaran</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3">
        <label class="form-label">Siswa</label>
        <select name="id_siswa" class="form-select" required>
          <?php foreach (($siswas ?? []) as $s): ?><option value="<?= (int) $s['id'] ?>"><?= esc($s['nis'] . ' — ' . $s['nama'] . ' (' . ($s['nama_rombel'] ?? '-') . ')') ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Jenis Pelanggaran</label>
        <select name="id_master_pelanggaran" class="form-select" required>
          <?php foreach (($masters ?? []) as $m): ?><option value="<?= (int) $m['id'] ?>">[<?= strtoupper(esc($m['kategori'])) ?> • <?= (int) $m['poin'] ?>] <?= esc($m['nama_pelanggaran']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3"><label class="form-label">Kronologi</label><textarea name="kronologi" rows="3" class="form-control" required></textarea></div>
      <div class="mb-2"><label class="form-label">Ganti Foto Bukti (Opsional)</label><input type="file" name="foto_bukti" accept="image/*" class="form-control"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan Perubahan</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('laporQuickNis')?.addEventListener('input', function () {
  const q = this.value.trim();
  const sel = document.getElementById('laporSiswaSel');
  for (const opt of sel.options) {
    if (opt.dataset.nis && opt.dataset.nis === q) { sel.value = opt.value; break; }
  }
});
document.getElementById('laporMasterSel')?.addEventListener('change', function () {
  const kat = this.options[this.selectedIndex]?.dataset?.kat || '';
  document.getElementById('alertBerat').classList.toggle('d-none', kat.toLowerCase() !== 'berat');
});
</script>
<?= $this->endSection() ?>
