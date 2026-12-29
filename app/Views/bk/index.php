<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $canManageBk = isset($auth) && $auth->hasAnyRole(['admin', 'kesiswaan', 'bk'], $authUser ?? null); ?>
<!-- Ambang Poin Dinamis -->
<div class="row g-3 mb-4">
  <?php
  $ambangColors = ['sim-well-amber', 'sim-well-indigo', 'sim-well-rose'];
  foreach (($ambangs ?? []) as $i => $a): ?>
    <div class="col-md-4">
      <div class="sim-kpi-card">
        <div class="flex-grow-1 min-w-0">
          <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="sim-kpi-label"><?= esc($a['nama_ambang']) ?></div>
            <?php if ($canManageBk): ?>
              <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Aturan Ambang"
                data-sim-edit="#modalAmbang" data-sim-title="Edit Aturan Ambang Poin BK"
                data-sim-values="<?= esc(json_encode(['id' => (int) $a['id'], 'nama_ambang' => $a['nama_ambang'], 'min_poin' => (int) $a['min_poin'], 'tindakan' => $a['tindakan']]), 'attr') ?>">
                <i class="bi bi-pencil-square"></i>
              </button>
            <?php endif; ?>
          </div>
          <div class="sim-kpi-value"><?= (int) $a['min_poin'] ?>+ Poin</div>
          <div class="sim-kpi-sub"><?= esc($a['tindakan']) ?></div>
        </div>
        <div class="sim-kpi-icon <?= $ambangColors[$i % 3] ?>"><i class="bi bi-shield-exclamation"></i></div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-heart-pulse text-danger"></i> Akumulasi Poin Valid &amp; Aksi Pembinaan BK</h2>
        <div class="sim-btn-cluster">
          <a href="<?= site_url('bk/validasi') ?>" class="btn-sim btn-soft-amber btn-sim-sm"><i class="bi bi-patch-check"></i> Antrean Validasi</a>
          <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalPrestasi" data-sim-title="Catat Prestasi &amp; Piagam Siswa"><i class="bi bi-trophy"></i> + Prestasi</button>
        </div>
      </div>
      <div class="sim-table-wrap">
        <table class="sim-table" data-sim-dt>
          <thead><tr><th>Siswa</th><th>Poin Valid</th><th>Prestasi (Terpisah)</th><th class="text-end" data-nosort="1">Aksi BK</th></tr></thead>
          <tbody>
            <?php foreach (($summary ?? []) as $row):
              $s = $row['siswa'];
              $p = (int) $row['poin'];
              $pr = (int) $row['prestasi'];
            ?>
              <tr>
                <td><div class="fw-semibold"><?= esc($s['nama']) ?></div><div class="small text-muted"><?= esc($s['nama_rombel'] ?? '-') ?> • <span class="font-mono-code"><?= esc($s['nis']) ?></span></div></td>
                <td>
                  <span class="sim-badge <?= $p >= 75 ? 'sim-badge-rose' : ($p >= 25 ? 'sim-badge-amber' : 'sim-badge-emerald') ?>">
                    <?= $p ?> Poin<?= $p >= 75 ? ' (!!)' : '' ?>
                  </span>
                </td>
                <td><span class="sim-badge sim-badge-indigo">+<?= $pr ?> Apresiasi</span></td>
                <td class="text-end">
                  <?php if ($p >= 25): ?>
                    <form action="<?= site_url('bk/surat/generate') ?>" method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id_siswa" value="<?= (int) $s['id'] ?>">
                      <button type="submit" class="btn-sim btn-soft-rose btn-sim-sm"><i class="bi bi-file-earmark-pdf"></i> Buat Surat PDF → WA</button>
                    </form>
                  <?php else: ?>
                    <span class="small text-muted">Kondusif</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="sim-card mb-4">
      <div class="sim-card-header"><h3 class="sim-card-title"><i class="bi bi-file-earmark-pdf text-danger"></i> Arsip Surat Panggilan PDF</h3></div>
      <div class="sim-card-body d-flex flex-column gap-2">
        <?php if (empty($surats)): ?>
          <div class="small text-muted text-center py-3">Belum ada surat panggilan diterbitkan. Klik "Buat Surat PDF → WA" pada siswa di atas ambang.</div>
        <?php else: ?>
          <?php foreach ($surats as $sp): ?>
            <div class="p-3 rounded-3 d-flex align-items-center justify-content-between gap-2" style="background:#f8fafc;border:1px solid #e2e8f0">
              <div>
                <div class="fw-bold small"><?= esc($sp['nama_siswa']) ?> <span class="text-muted">(<?= esc($sp['nama_rombel']) ?>)</span></div>
                <div class="font-mono-code text-muted" style="font-size:0.74rem"><?= esc($sp['nomor_surat']) ?> • Tgl <?= esc($sp['tanggal_panggilan']) ?></div>
              </div>
              <a href="<?= site_url('files/' . $sp['file_pdf']) ?>" target="_blank" class="btn-sim btn-soft-indigo btn-sim-sm"><i class="bi bi-download"></i> PDF</a>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="sim-card">
      <div class="sim-card-header"><h3 class="sim-card-title"><i class="bi bi-trophy-fill text-warning"></i> Galeri Prestasi Siswa (Komponen 4 SPMI)</h3></div>
      <div class="sim-card-body d-flex flex-column gap-2">
        <?php foreach (($prestasis ?? []) as $pr): ?>
          <div class="p-3 rounded-3 d-flex align-items-center justify-content-between gap-2" style="background:#fafcff;border:1px solid #e2e8f0">
            <div>
              <div class="fw-bold small"><?= esc($pr['nama_siswa']) ?> <span class="sim-badge sim-badge-emerald">+<?= (int) $pr['poin_apresiasi'] ?></span></div>
              <div class="small text-muted"><?= esc($pr['nama_prestasi']) ?> • <?= esc($pr['tingkat']) ?></div>
            </div>
            <div class="d-flex align-items-center gap-1 flex-shrink-0">
              <?php if (! empty($pr['file_piagam'])): ?>
                <a href="<?= site_url('files/' . $pr['file_piagam']) ?>" target="_blank" class="btn-sim btn-soft-amber btn-sim-sm"><i class="bi bi-award"></i> Piagam</a>
              <?php else: ?>
                <span class="sim-badge sim-badge-indigo"><?= esc($pr['peringkat']) ?></span>
              <?php endif; ?>
              <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Prestasi"
                data-sim-edit="#modalPrestasi" data-sim-title="Edit Prestasi Siswa"
                data-sim-values="<?= esc(json_encode([
                    'id' => (int) $pr['id'], 'id_siswa' => (int) $pr['id_siswa'],
                    'nama_prestasi' => $pr['nama_prestasi'], 'tingkat' => $pr['tingkat'],
                    'peringkat' => $pr['peringkat'], 'poin_apresiasi' => (int) $pr['poin_apresiasi'],
                ]), 'attr') ?>">
                <i class="bi bi-pencil-square"></i>
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Ambang Poin BK -->
<div class="modal fade" id="modalAmbang" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('bk/ambang/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Edit Aturan Ambang Poin BK</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-2 mb-3">
        <div class="col-8"><label class="form-label">Nama Ambang</label><input type="text" name="nama_ambang" class="form-control" required></div>
        <div class="col-4"><label class="form-label">Min. Poin</label><input type="number" name="min_poin" class="form-control" min="1" required></div>
      </div>
      <div class="mb-2"><label class="form-label">Tindakan Otomatis / Pembinaan</label><textarea name="tindakan" rows="2" class="form-control" required></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan Ambang</button></div>
  </form>
</div></div></div>

<!-- Modal Prestasi -->
<div class="modal fade" id="modalPrestasi" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('bk/prestasi/store') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Catat Prestasi &amp; Piagam Siswa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3">
        <label class="form-label">Siswa</label>
        <select name="id_siswa" class="form-select" required>
          <?php foreach (($siswas ?? []) as $s): ?><option value="<?= (int) $s['id'] ?>"><?= esc($s['nama'] . ' (' . ($s['nama_rombel'] ?? '-') . ')') ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3"><label class="form-label">Nama Lomba / Prestasi</label><input type="text" name="nama_prestasi" class="form-control" placeholder="Juara 1 LKS Provinsi NTB" required></div>
      <div class="row g-2 mb-3">
        <div class="col-4"><label class="form-label">Tingkat</label><select name="tingkat" class="form-select"><option>Sekolah</option><option>Kabupaten</option><option selected>Provinsi</option><option>Nasional</option></select></div>
        <div class="col-4"><label class="form-label">Peringkat</label><input type="text" name="peringkat" class="form-control" value="Juara 1"></div>
        <div class="col-4"><label class="form-label">Poin Apresiasi</label><input type="number" name="poin_apresiasi" class="form-control" value="40"></div>
      </div>
      <div class="mb-2"><label class="form-label">Unggah Piagam (PDF/JPG — kosongkan saat edit jika tetap)</label><input type="file" name="file_piagam" class="form-control" accept=".pdf,image/*"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan Prestasi</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
