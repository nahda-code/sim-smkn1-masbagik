<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card">
  <div class="sim-card-header">
    <div>
      <h2 class="sim-card-title"><i class="bi bi-lock-fill text-danger"></i> Catatan Konseling Psikologis Privat (Khusus Guru BK)</h2>
      <div class="text-muted small">Terisolasi ketat: Admin, Kesiswaan, dan Wali Kelas tidak memiliki akses membaca catatan sesi ini.</div>
    </div>
    <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalKonseling" data-sim-title="Catat Sesi Konseling Privat"><i class="bi bi-plus-lg"></i> Catat Sesi Konseling</button>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead><tr><th>Tanggal</th><th>Siswa</th><th>Topik</th><th>Catatan Psikologis Privat</th><th>Tindak Lanjut</th><th class="text-end" data-nosort="1">Edit</th></tr></thead>
      <tbody>
        <?php foreach (($rows ?? []) as $k): ?>
          <tr>
            <td class="font-mono-code"><?= esc($k['tanggal']) ?></td>
            <td><div class="fw-semibold"><?= esc($k['nama_siswa']) ?></div><div class="small text-muted"><?= esc($k['nama_rombel'] ?? '-') ?></div></td>
            <td class="fw-semibold"><?= esc($k['topik']) ?></td>
            <td style="max-width:340px"><?= esc($k['catatan_privat_psikologis']) ?></td>
            <td><?= esc($k['tindak_lanjut'] ?? '-') ?></td>
            <td class="text-end">
              <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Sesi Konseling"
                data-sim-edit="#modalKonseling" data-sim-title="Edit Sesi Konseling Privat"
                data-sim-values="<?= esc(json_encode([
                    'id' => (int) $k['id'], 'id_siswa' => (int) $k['id_siswa'], 'tanggal' => $k['tanggal'],
                    'topik' => $k['topik'], 'catatan_privat_psikologis' => $k['catatan_privat_psikologis'],
                    'tindak_lanjut' => $k['tindak_lanjut'] ?? '',
                ]), 'attr') ?>">
                <i class="bi bi-pencil-square"></i>
              </button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalKonseling" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('bk/konseling/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Catat Sesi Konseling Privat</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-2 mb-3">
        <div class="col-7">
          <label class="form-label">Siswa</label>
          <select name="id_siswa" class="form-select" required>
            <?php foreach (($siswas ?? []) as $s): ?><option value="<?= (int) $s['id'] ?>"><?= esc($s['nama'] . ' (' . ($s['nama_rombel'] ?? '-') . ')') ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-5"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
      </div>
      <div class="mb-3"><label class="form-label">Topik Konseling</label><input type="text" name="topik" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Catatan Psikologis Privat (Hanya BK)</label><textarea name="catatan_privat_psikologis" rows="3" class="form-control" required></textarea></div>
      <div class="mb-2"><label class="form-label">Rencana Tindak Lanjut</label><textarea name="tindak_lanjut" rows="2" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan Sesi</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
