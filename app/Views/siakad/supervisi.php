<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card">
  <div class="sim-card-header">
    <h2 class="sim-card-title"><i class="bi bi-award text-primary"></i> Supervisi Akademik Berbasis Rubrik Digital</h2>
    <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalSup" data-sim-title="Penilaian Supervisi Akademik"><i class="bi bi-plus-lg"></i> Catat Supervisi</button>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead><tr><th>Tanggal</th><th>Guru &amp; Mapel</th><th>Rombel</th><th>Skor Rubrik</th><th>Predikat</th><th class="text-end" data-nosort="1">Aksi</th></tr></thead>
      <tbody>
        <?php foreach (($rows ?? []) as $sp): ?>
          <tr>
            <td class="font-mono-code"><?= esc($sp['tanggal']) ?></td>
            <td><div class="fw-semibold"><?= esc($sp['nama_guru']) ?></div><div class="small text-muted"><?= esc($sp['nama_mapel']) ?></div></td>
            <td><?= esc($sp['nama_rombel']) ?></td>
            <td class="font-mono-code fw-bold"><?= number_format((float) $sp['skor_akhir'], 1) ?></td>
            <td><span class="sim-badge sim-badge-emerald"><?= esc($sp['predikat']) ?></span></td>
            <td class="text-end">
              <div class="sim-btn-cluster justify-content-end">
                <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Penilaian Supervisi"
                  data-sim-edit="#modalSup" data-sim-title="Edit Penilaian Supervisi Akademik"
                  data-sim-values="<?= esc(json_encode([
                      'id' => (int) $sp['id'], 'tanggal' => $sp['tanggal'],
                      'id_guru' => (int) $sp['id_guru'], 'id_mapel' => (int) $sp['id_mapel'],
                      'id_rombel' => (int) $sp['id_rombel'],
                      'skor_perencanaan' => (int) $sp['skor_perencanaan'],
                      'skor_pelaksanaan' => (int) $sp['skor_pelaksanaan'],
                      'skor_asesmen' => (int) $sp['skor_asesmen'],
                      'rekomendasi' => $sp['rekomendasi'] ?? '',
                  ]), 'attr') ?>">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <a href="<?= site_url('siakad/supervisi/pdf/' . (int) $sp['id']) ?>" target="_blank" class="btn-sim btn-soft-indigo btn-sim-sm"><i class="bi bi-file-earmark-pdf"></i> Cetak PDF</a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalSup" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('siakad/supervisi/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Penilaian Supervisi Akademik</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-2 mb-3">
        <div class="col-7"><label class="form-label">Guru</label><select name="id_guru" class="form-select"><?php foreach (($gurus ?? []) as $g): ?><option value="<?= (int) $g['id'] ?>"><?= esc($g['nama']) ?></option><?php endforeach; ?></select></div>
        <div class="col-5"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
      </div>
      <div class="row g-2 mb-3">
        <div class="col-6"><label class="form-label">Mapel</label><select name="id_mapel" class="form-select"><?php foreach (($mapels ?? []) as $m): ?><option value="<?= (int) $m['id'] ?>"><?= esc($m['nama_mapel']) ?></option><?php endforeach; ?></select></div>
        <div class="col-6"><label class="form-label">Rombel</label><select name="id_rombel" class="form-select"><?php foreach (($rombels ?? []) as $rb): ?><option value="<?= (int) $rb['id'] ?>"><?= esc($rb['nama_rombel']) ?></option><?php endforeach; ?></select></div>
      </div>
      <div class="row g-2 mb-3">
        <div class="col-4"><label class="form-label">Perencanaan</label><input type="number" name="skor_perencanaan" class="form-control" value="90" min="0" max="100"></div>
        <div class="col-4"><label class="form-label">Pelaksanaan</label><input type="number" name="skor_pelaksanaan" class="form-control" value="88" min="0" max="100"></div>
        <div class="col-4"><label class="form-label">Asesmen</label><input type="number" name="skor_asesmen" class="form-control" value="86" min="0" max="100"></div>
      </div>
      <div class="mb-2"><label class="form-label">Rekomendasi Pembinaan</label><textarea name="rekomendasi" rows="2" class="form-control" required></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan Supervisi</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
