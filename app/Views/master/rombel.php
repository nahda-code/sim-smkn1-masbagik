<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card">
  <div class="sim-card-header">
    <div>
      <h2 class="sim-card-title"><i class="bi bi-diagram-3 text-primary"></i> Master Rombel &amp; Penetapan Wali Kelas</h2>
      <div class="text-muted small">Wali Kelas melekat pada tabel <code>rombel.id_wali_kelas</code> (otomatis mengunci cakupan validasi izin &amp; laporan pelanggaran kelasnya).</div>
    </div>
    <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalRombel" data-sim-title="Tambah Rombel &amp; Wali Kelas"><i class="bi bi-plus-lg"></i> Tambah Rombel</button>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead><tr><th>Nama Rombel</th><th>Tingkat</th><th>Jurusan</th><th>Wali Kelas Terikat</th><th class="text-end" data-nosort="1">Aksi</th></tr></thead>
      <tbody>
        <?php foreach (($rows ?? []) as $r): ?>
          <tr>
            <td class="fw-bold"><?= esc($r['nama_rombel']) ?></td>
            <td><span class="sim-badge sim-badge-slate">Kelas <?= esc($r['tingkat']) ?></span></td>
            <td><span class="sim-badge sim-badge-indigo"><?= esc($r['kode_jurusan']) ?></span> <?= esc($r['nama_jurusan']) ?></td>
            <td><i class="bi bi-person-check text-success me-1"></i><?= esc($r['nama_wali'] ?? 'Belum ditetapkan') ?></td>
            <td class="text-end">
              <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Rombel & Wali Kelas"
                data-sim-edit="#modalRombel" data-sim-title="Edit Rombel &amp; Wali Kelas"
                data-sim-values="<?= esc(json_encode(['id' => (int) $r['id'], 'nama_rombel' => $r['nama_rombel'], 'tingkat' => $r['tingkat'], 'id_jurusan' => (int) $r['id_jurusan'], 'id_wali_kelas' => (string) ($r['id_wali_kelas'] ?? '')]), 'attr') ?>">
                <i class="bi bi-pencil-square"></i>
              </button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalRombel" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('master/rombel/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Rombel &amp; Wali Kelas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-2 mb-3">
        <div class="col-8"><label class="form-label">Nama Rombel</label><input type="text" name="nama_rombel" class="form-control" placeholder="XII TKJ 1" required></div>
        <div class="col-4"><label class="form-label">Tingkat</label><select name="tingkat" class="form-select"><option>X</option><option selected>XI</option><option>XII</option></select></div>
      </div>
      <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <select name="id_jurusan" class="form-select" required>
          <?php foreach (($jurusans ?? []) as $j): ?><option value="<?= (int) $j['id'] ?>"><?= esc($j['kode'] . ' — ' . $j['nama_jurusan']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="mb-2">
        <label class="form-label">Wali Kelas</label>
        <select name="id_wali_kelas" class="form-select">
          <option value="">-- Pilih Wali Kelas --</option>
          <?php foreach (($gurus ?? []) as $g): ?><option value="<?= (int) $g['id'] ?>"><?= esc($g['nama']) ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
