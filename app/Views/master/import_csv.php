<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="sim-card">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-file-earmark-spreadsheet text-primary"></i> Unggah CSV Dapodik</h2>
      </div>
      <div class="sim-card-body">
        <p class="small text-muted">Mendukung file ekspor Dapodik maupun template bawaan. Sistem otomatis mengenali kolom <code>Nama/Nama Lengkap</code>, <code>NIS/NIPD</code>, <code>NISN</code>, <code>Rombel Saat Ini</code>, dan <code>HP/No WA Ortu</code>.</p>
        <div class="sim-btn-cluster mb-4">
          <a href="<?= site_url('master/import-csv/template/siswa') ?>" class="btn-sim btn-sim-outline btn-sim-sm"><i class="bi bi-download"></i> Template Siswa</a>
          <a href="<?= site_url('master/import-csv/template/guru') ?>" class="btn-sim btn-sim-outline btn-sim-sm"><i class="bi bi-download"></i> Template Guru</a>
        </div>
        <form action="<?= site_url('master/import-csv/preview') ?>" method="post" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Jenis Data</label>
            <select name="type" class="form-select">
              <option value="siswa">Data Peserta Didik (Siswa)</option>
              <option value="guru">Data Pendidik &amp; Staf (Guru)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Pilih Berkas CSV</label>
            <input type="file" name="csv_file" accept=".csv,text/csv" class="form-control" required>
          </div>
          <button type="submit" class="btn-sim btn-sim-primary w-100"><i class="bi bi-eye"></i> Pratinjau &amp; Validasi Baris</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-check2-circle text-success"></i> Hasil Pratinjau Validasi</h2>
        <?php if (! empty($preview['data']['valid_rows'])): ?>
          <form action="<?= site_url('master/import-csv/commit') ?>" method="post" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="btn-sim btn-sim-emerald btn-sim-sm">
              <i class="bi bi-database-add"></i> Impor <?= count($preview['data']['valid_rows']) ?> Baris Valid
            </button>
          </form>
        <?php endif; ?>
      </div>
      <div class="sim-card-body">
        <?php if (empty($preview)): ?>
          <div class="text-center text-muted py-5">
            <i class="bi bi-cloud-upload fs-1 d-block mb-2 opacity-50"></i>
            Belum ada file diunggah. Unggah berkas CSV di sebelah kiri untuk melihat pratinjau.
          </div>
        <?php else: ?>
          <div class="d-flex gap-2 mb-3">
            <span class="sim-badge sim-badge-emerald">Valid: <?= count($preview['data']['valid_rows']) ?></span>
            <span class="sim-badge sim-badge-rose">Dilewati / Galat: <?= count($preview['data']['errors']) ?></span>
          </div>
          <?php if (! empty($preview['data']['errors'])): ?>
            <div class="p-3 rounded-3 mb-3 small" style="background:#fff1f2;color:#be123c">
              <strong>Baris dilewati:</strong>
              <ul class="mb-0 mt-1">
                <?php foreach ($preview['data']['errors'] as $err): ?>
                  <li>Baris <?= (int) $err['line'] ?>: <?= esc($err['reason']) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
          <div class="sim-table-wrap">
            <table class="sim-table">
              <thead><tr><th>Kode</th><th>Nama</th><th>Unit / Rombel</th></tr></thead>
              <tbody>
                <?php foreach (array_slice($preview['data']['valid_rows'], 0, 20) as $vr): ?>
                  <tr>
                    <td class="font-mono-code"><?= esc($vr['nis'] ?? $vr['nip'] ?? '-') ?></td>
                    <td class="fw-semibold"><?= esc($vr['nama']) ?></td>
                    <td><?= esc($vr['rombel'] ?? $vr['jabatan'] ?? '-') ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
