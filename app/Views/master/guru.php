<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card">
  <div class="sim-card-header">
    <h2 class="sim-card-title"><i class="bi bi-person-badge text-success"></i> Data Pendidik &amp; Tenaga Kependidikan</h2>
    <div class="sim-btn-cluster">
      <a href="<?= site_url('kartu/print?type=guru&code_mode=both&side_mode=duplex') ?>" target="_blank" class="btn-sim btn-soft-emerald btn-sim-sm"><i class="bi bi-printer"></i> Cetak Kartu Semua Guru</a>
      <a href="<?= site_url('master/import-csv') ?>" class="btn-sim btn-soft-indigo btn-sim-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Import CSV</a>
      <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalGuru" data-sim-title="Tambah Guru / Staf"><i class="bi bi-plus-lg"></i> Tambah Guru/Staf</button>
    </div>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead>
        <tr>
          <th>Nama</th>
          <th>NIP / Kode Scan</th>
          <th>Kategori</th>
          <th>Jabatan</th>
          <th>No. WA</th>
          <th class="text-end" data-nosort="1">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($rows ?? []) as $g): ?>
          <tr>
            <td class="fw-semibold"><?= esc($g['nama']) ?></td>
            <td class="font-mono-code"><?= esc($g['nip']) ?></td>
            <td><span class="sim-badge <?= $g['jenis'] === 'Staf' ? 'sim-badge-slate' : 'sim-badge-emerald' ?>"><?= esc($g['jenis']) ?></span></td>
            <td><?= esc($g['jabatan'] ?? '-') ?></td>
            <td class="font-mono-code"><?= esc($g['no_wa'] ?? '-') ?></td>
            <td class="text-end">
              <div class="btn-icon-group">
                <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Guru/Staf"
                  data-sim-edit="#modalGuru" data-sim-title="Edit Data Guru / Staf"
                  data-sim-values="<?= esc(json_encode(['id' => (int) $g['id'], 'nip' => $g['nip'], 'nama' => $g['nama'], 'jenis' => $g['jenis'], 'jabatan' => $g['jabatan'] ?? '', 'no_wa' => $g['no_wa'] ?? '']), 'attr') ?>">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <a href="<?= site_url('kartu/print?type=guru&ids=' . (int) $g['id']) ?>" target="_blank" class="btn-icon-sm btn-soft-emerald" title="Cetak Kartu CR80"><i class="bi bi-credit-card-2-front"></i></a>
                <form action="<?= site_url('master/guru/delete/' . (int) $g['id']) ?>" method="post" class="d-inline" data-confirm="Nonaktifkan guru/staf ini?">
                  <?= csrf_field() ?>
                  <button class="btn-icon-sm btn-soft-rose" title="Nonaktifkan"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalGuru" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('master/guru/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Guru / Staf</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3"><label class="form-label">NIP / ID Pegawai</label><input type="text" name="nip" class="form-control font-mono-code" required></div>
      <div class="mb-3"><label class="form-label">Nama Lengkap &amp; Gelar</label><input type="text" name="nama" class="form-control" required></div>
      <div class="row g-2 mb-3">
        <div class="col-6"><label class="form-label">Kategori</label><select name="jenis" class="form-select"><option value="Guru">Guru (Kartu Emerald)</option><option value="Staf">Staf (Kartu Slate)</option></select></div>
        <div class="col-6"><label class="form-label">No. WhatsApp</label><input type="text" name="no_wa" class="form-control font-mono-code" placeholder="0819..."></div>
      </div>
      <div class="mb-2"><label class="form-label">Jabatan / Tugas</label><input type="text" name="jabatan" class="form-control" placeholder="Guru Produktif TKJ"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
