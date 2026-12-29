<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card">
  <div class="sim-card-header">
    <h2 class="sim-card-title"><i class="bi bi-folder2-open text-primary"></i> Perangkat Ajar (CP / ATP / Modul Ajar / Prota / Promes)</h2>
    <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalPrgkt" data-sim-title="Unggah Perangkat Ajar"><i class="bi bi-upload"></i> Unggah Perangkat Ajar</button>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead><tr><th>Guru</th><th>Jenis &amp; Mapel</th><th>Judul Dokumen</th><th>Status</th><th class="text-end" data-nosort="1">Aksi &amp; Validasi</th></tr></thead>
      <tbody>
        <?php foreach (($rows ?? []) as $p): ?>
          <tr>
            <td class="fw-semibold"><?= esc($p['nama_guru']) ?></td>
            <td><span class="sim-badge sim-badge-indigo"><?= esc($p['jenis']) ?></span><div class="small text-muted mt-1"><?= esc($p['nama_mapel']) ?> (Kls <?= esc($p['tingkat']) ?>)</div></td>
            <td>
              <div class="fw-semibold"><?= esc($p['judul']) ?></div>
              <?php if (! empty($p['catatan_waka'])): ?><div class="small text-warning">Catatan: <?= esc($p['catatan_waka']) ?></div><?php endif; ?>
              <?php if (! empty($p['file_path'])): ?><a href="<?= site_url('files/' . $p['file_path']) ?>" target="_blank" class="btn-sim btn-soft-slate btn-sim-sm mt-1"><i class="bi bi-file-earmark-pdf"></i> Pratinjau PDF</a><?php endif; ?>
            </td>
            <td><span class="sim-badge <?= sim_badge_class((string) $p['status_validasi']) ?>"><?= esc($p['status_validasi']) ?></span></td>
            <td class="text-end">
              <div class="sim-btn-cluster justify-content-end">
                <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Perangkat Ajar"
                  data-sim-edit="#modalPrgkt" data-sim-title="Edit Perangkat Ajar"
                  data-sim-values="<?= esc(json_encode([
                      'id' => (int) $p['id'], 'jenis' => $p['jenis'], 'tingkat' => $p['tingkat'],
                      'id_mapel' => (int) $p['id_mapel'], 'judul' => $p['judul'],
                  ]), 'attr') ?>">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <?php if ($isWaka): ?>
                  <form action="<?= site_url('siakad/perangkat/validate/' . (int) $p['id']) ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="disetujui">
                    <input type="hidden" name="catatan_waka" value="Sesuai KSP & Kurikulum Merdeka">
                    <button class="btn-sim btn-soft-emerald btn-sim-sm"><i class="bi bi-check-lg"></i> Setujui</button>
                  </form>
                  <form action="<?= site_url('siakad/perangkat/validate/' . (int) $p['id']) ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="status" value="revisi">
                    <input type="hidden" name="catatan_waka" value="Mohon lengkapi rubrik asesmen praktik.">
                    <button class="btn-sim btn-soft-amber btn-sim-sm"><i class="bi bi-whatsapp"></i> Revisi + WA</button>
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

<div class="modal fade" id="modalPrgkt" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('siakad/perangkat/store') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Unggah Perangkat Ajar</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-2 mb-3">
        <div class="col-6"><label class="form-label">Jenis Dokumen</label><select name="jenis" class="form-select"><option>Modul Ajar</option><option>CP</option><option>ATP</option><option>Prota</option><option>Promes</option></select></div>
        <div class="col-6"><label class="form-label">Tingkat</label><select name="tingkat" class="form-select"><option>X</option><option selected>XI</option><option>XII</option></select></div>
      </div>
      <div class="mb-3"><label class="form-label">Mata Pelajaran</label><select name="id_mapel" class="form-select"><?php foreach (($mapels ?? []) as $m): ?><option value="<?= (int) $m['id'] ?>"><?= esc($m['nama_mapel']) ?></option><?php endforeach; ?></select></div>
      <div class="mb-3"><label class="form-label">Judul Perangkat Ajar</label><input type="text" name="judul" class="form-control" required></div>
      <div class="mb-2"><label class="form-label">Berkas PDF / DOCX (kosongkan saat edit jika tetap)</label><input type="file" name="file_perangkat" class="form-control" accept=".pdf,.doc,.docx"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
