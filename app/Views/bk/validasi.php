<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card">
  <div class="sim-card-header">
    <div>
      <h2 class="sim-card-title"><i class="bi bi-patch-check-fill text-primary"></i> Validasi Berjenjang Laporan Pelanggaran</h2>
      <div class="text-muted small">Setiap keputusan Setujui / Tolak wajib disertai catatan audit untuk Portal SPMI.</div>
    </div>
    <div class="sim-segmented">
      <a href="<?= site_url('bk/validasi?status=pending') ?>" class="sim-seg-btn <?= $status === 'pending' ? 'active' : '' ?>">Pending <span class="sim-badge sim-badge-amber"><?= (int) $counts['pending'] ?></span></a>
      <a href="<?= site_url('bk/validasi?status=valid') ?>" class="sim-seg-btn <?= $status === 'valid' ? 'active' : '' ?>">Valid <span class="sim-badge sim-badge-emerald"><?= (int) $counts['valid'] ?></span></a>
      <a href="<?= site_url('bk/validasi?status=ditolak') ?>" class="sim-seg-btn <?= $status === 'ditolak' ? 'active' : '' ?>">Ditolak <span class="sim-badge sim-badge-rose"><?= (int) $counts['ditolak'] ?></span></a>
    </div>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead><tr><th>Tanggal</th><th>Siswa</th><th>Pelanggaran &amp; Kronologi</th><th>Pelapor</th><th class="text-end" data-nosort="1">Aksi Validasi</th></tr></thead>
      <tbody>
        <?php foreach (($rows ?? []) as $r): ?>
          <tr>
            <td class="font-mono-code"><?= esc($r['tanggal']) ?></td>
            <td><div class="fw-semibold"><?= esc($r['nama_siswa']) ?></div><div class="small text-muted"><?= esc($r['nama_rombel'] ?? '-') ?></div></td>
            <td style="max-width:340px">
              <span class="sim-badge <?= sim_badge_class((string) $r['kategori_snapshot']) ?>"><?= esc($r['kategori_snapshot']) ?> • <?= (int) $r['poin_snapshot'] ?> Poin</span>
              <div class="fw-semibold small mt-1"><?= esc($r['nama_pelanggaran']) ?></div>
              <div class="text-muted small"><?= esc($r['kronologi']) ?></div>
              <?php if (! empty($r['foto_bukti'])): ?>
                <a href="<?= site_url('files/' . $r['foto_bukti']) ?>" target="_blank" class="btn-sim btn-soft-slate btn-sim-sm mt-1"><i class="bi bi-image"></i> Lihat Foto Bukti</a>
              <?php endif; ?>
            </td>
            <td>
              <div class="fw-semibold small"><?= esc($r['pelapor_nama_snapshot']) ?></div>
              <?php if (! empty($r['wa_pelapor'])): ?>
                <a href="https://wa.me/<?= esc(preg_replace('/^0/', '62', preg_replace('/\D/', '', (string) $r['wa_pelapor']))) ?>" target="_blank" class="btn-sim btn-soft-emerald btn-sim-sm mt-1"><i class="bi bi-whatsapp"></i> WA Pelapor</a>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <?php if ($r['status_validasi'] === 'pending'): ?>
                <button type="button" class="btn-sim btn-soft-indigo btn-sim-sm" onclick="openValModal(<?= (int) $r['id'] ?>, '<?= esc($r['nama_siswa'], 'js') ?>', '<?= esc($r['nama_pelanggaran'], 'js') ?>')">
                  <i class="bi bi-check2-circle"></i> Putuskan Validasi
                </button>
              <?php else: ?>
                <span class="sim-badge <?= sim_badge_class((string) $r['status_validasi']) ?>"><?= esc($r['status_validasi']) ?></span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Keputusan Validasi + Catatan Wajib Audit SPMI -->
<div class="modal fade" id="modalValidasi" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form id="formValidasi" method="post">
    <?= csrf_field() ?>
    <div class="modal-header"><h5 class="modal-title fw-bold">Keputusan Validasi &amp; Audit SPMI</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="p-3 rounded-3 mb-3" style="background:#f8fafc;border:1px solid #e2e8f0">
        <div class="fw-bold" id="valSiswa"></div>
        <div class="small text-muted" id="valPlg"></div>
      </div>
      <div class="mb-3">
        <label class="form-label">Keputusan</label>
        <select name="decision" class="form-select">
          <option value="valid">Setujui (Masuk Poin Valid &amp; Cek Ambang Eskalasi)</option>
          <option value="ditolak">Tolak Laporan (Tidak menambah poin)</option>
        </select>
      </div>
      <div class="mb-2">
        <label class="form-label">Catatan Validasi (Wajib untuk Audit SPMI)</label>
        <textarea name="catatan_audit" rows="3" class="form-control" required placeholder="Tuliskan hasil klarifikasi siswa/saksi/Wali Kelas..."></textarea>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan Keputusan</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openValModal(id, siswa, plg) {
  document.getElementById('formValidasi').action = '<?= site_url('bk/validasi/decide') ?>/' + id;
  document.getElementById('valSiswa').textContent = siswa;
  document.getElementById('valPlg').textContent = plg;
  new bootstrap.Modal(document.getElementById('modalValidasi')).show();
}
</script>
<?= $this->endSection() ?>
