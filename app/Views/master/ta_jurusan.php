<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-6">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-calendar2-week text-primary"></i> Tahun Ajaran</h2>
        <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalTa" data-sim-title="Tambah Tahun Ajaran"><i class="bi bi-plus-lg"></i> Tambah TA</button>
      </div>
      <div class="sim-table-wrap">
        <table class="sim-table">
          <thead><tr><th>Tahun Ajaran</th><th>Semester</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            <?php foreach (($taList ?? []) as $t): ?>
              <tr>
                <td class="fw-semibold"><?= esc($t['nama']) ?></td>
                <td><?= esc($t['semester']) ?></td>
                <td><span class="sim-badge <?= (int) $t['is_active'] === 1 ? 'sim-badge-emerald' : 'sim-badge-slate' ?>"><?= (int) $t['is_active'] === 1 ? 'Aktif' : 'Arsip' ?></span></td>
                <td class="text-end">
                  <div class="sim-btn-cluster justify-content-end">
                    <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Tahun Ajaran"
                      data-sim-edit="#modalTa" data-sim-title="Edit Tahun Ajaran"
                      data-sim-values="<?= esc(json_encode(['id' => (int) $t['id'], 'nama' => $t['nama'], 'semester' => $t['semester'], 'is_active' => (int) $t['is_active'] === 1]), 'attr') ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <?php if ((int) $t['is_active'] !== 1): ?>
                      <form action="<?= site_url('master/tahun-ajaran/activate/' . (int) $t['id']) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button class="btn-sim btn-soft-emerald btn-sim-sm"><i class="bi bi-check2-circle"></i> Aktifkan</button>
                      </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-cpu text-success"></i> Konsentrasi Keahlian / Jurusan</h2>
        <button type="button" class="btn-sim btn-soft-emerald btn-sim-sm" data-sim-create="#modalJurusan" data-sim-title="Tambah Jurusan"><i class="bi bi-plus-lg"></i> Tambah Jurusan</button>
      </div>
      <div class="sim-table-wrap">
        <table class="sim-table">
          <thead><tr><th>Kode</th><th>Nama Jurusan</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            <?php foreach (($jurusanList ?? []) as $j): ?>
              <tr>
                <td><span class="sim-badge sim-badge-indigo font-mono-code"><?= esc($j['kode']) ?></span></td>
                <td class="fw-semibold"><?= esc($j['nama_jurusan']) ?></td>
                <td class="text-end">
                  <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Jurusan"
                    data-sim-edit="#modalJurusan" data-sim-title="Edit Jurusan"
                    data-sim-values="<?= esc(json_encode(['id' => (int) $j['id'], 'kode' => $j['kode'], 'nama_jurusan' => $j['nama_jurusan']]), 'attr') ?>">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal TA -->
<div class="modal fade" id="modalTa" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('master/tahun-ajaran/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Tahun Ajaran</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3"><label class="form-label">Tahun Ajaran</label><input type="text" name="nama" class="form-control" placeholder="2027/2028" required></div>
      <div class="mb-3"><label class="form-label">Semester</label><select name="semester" class="form-select"><option>Ganjil</option><option>Genap</option></select></div>
      <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="taAct"><label class="form-check-label small" for="taAct">Jadikan Tahun Ajaran Aktif</label></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan</button></div>
  </form>
</div></div></div>

<!-- Modal Jurusan -->
<div class="modal fade" id="modalJurusan" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('master/jurusan/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Jurusan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3"><label class="form-label">Kode Singkat</label><input type="text" name="kode" class="form-control" placeholder="DKV" required></div>
      <div class="mb-3"><label class="form-label">Nama Lengkap Jurusan</label><input type="text" name="nama_jurusan" class="form-control" placeholder="Desain Komunikasi Visual" required></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
