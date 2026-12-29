<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Toolbar Cetak Kartu CR80 Inline -->
<div class="sim-card mb-3">
  <div class="sim-card-body py-3">
    <div class="sim-toolbar">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <form method="get" class="d-flex align-items-center gap-2 m-0">
          <select name="rombel" onchange="this.form.submit()" class="form-select form-select-sm" style="width:auto">
            <option value="0">Kelas: Semua</option>
            <?php foreach (($rombels ?? []) as $rb): ?>
              <option value="<?= (int) $rb['id'] ?>" <?= (int) $rb['id'] === (int) ($selectedRombel ?? 0) ? 'selected' : '' ?>><?= esc($rb['nama_rombel']) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
        <select id="crCodeMode" class="form-select form-select-sm" style="width:auto">
          <option value="both">Kode: Barcode + QR</option>
          <option value="barcode">Kode: Barcode Code-128</option>
          <option value="qr">Kode: QR Code</option>
        </select>
        <select id="crSideMode" class="form-select form-select-sm" style="width:auto">
          <option value="duplex">Sisi: Bolak-Balik</option>
          <option value="front">Sisi: Depan Saja</option>
        </select>
      </div>
      <div class="sim-btn-cluster">
        <button type="button" class="btn-sim btn-soft-indigo btn-sim-sm" onclick="printSelectedCards()">
          <i class="bi bi-check2-square"></i> Cetak Terpilih (<span id="selectedCount">0</span>)
        </button>
        <button type="button" class="btn-sim btn-soft-emerald btn-sim-sm" onclick="printAllClassCards()">
          <i class="bi bi-printer"></i> Cetak 1 Kelas / Semua
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Daftar Siswa -->
<div class="sim-card">
  <div class="sim-card-header">
    <h2 class="sim-card-title"><i class="bi bi-people text-primary"></i> Daftar Peserta Didik &amp; Guru Wali</h2>
    <div class="sim-btn-cluster">
      <a href="<?= site_url('master/import-csv') ?>" class="btn-sim btn-soft-indigo btn-sim-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Import CSV Dapodik</a>
      <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalSiswa" data-sim-title="Tambah Peserta Didik"><i class="bi bi-plus-lg"></i> Tambah Siswa</button>
    </div>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead>
        <tr>
          <th data-nosort="1" style="width:36px"><input type="checkbox" class="form-check-input" id="checkAllSiswa"></th>
          <th>Warga / Siswa</th>
          <th>Kode Scan (NIS / NISN)</th>
          <th>Rombel</th>
          <th>Guru Wali (Lintas Kelas)</th>
          <th>WA Orang Tua</th>
          <th class="text-end" data-nosort="1">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($rows ?? []) as $s): ?>
          <tr>
            <td><input type="checkbox" class="form-check-input siswa-chk" value="<?= (int) $s['id'] ?>"></td>
            <td>
              <div class="fw-semibold"><?= esc($s['nama']) ?></div>
              <div class="text-muted small"><?= esc($s['jk'] === 'P' ? 'Perempuan' : 'Laki-laki') ?><?= (int) $s['status_pkl'] === 1 ? ' • <span class="sim-badge sim-badge-indigo">PKL</span>' : '' ?></div>
            </td>
            <td>
              <span class="sim-badge sim-badge-indigo font-mono-code"><?= esc($s['nis']) ?></span>
              <div class="font-mono-code text-muted" style="font-size:0.74rem">NISN: <?= esc($s['nisn']) ?></div>
            </td>
            <td><span class="fw-semibold"><?= esc($s['nama_rombel'] ?? '-') ?></span></td>
            <td><?= esc($s['nama_guru_wali'] ?? '-') ?></td>
            <td class="font-mono-code"><?= esc($s['no_wa_ortu'] ?? '-') ?></td>
            <td class="text-end">
              <div class="btn-icon-group">
                <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Data Siswa"
                  data-sim-edit="#modalSiswa" data-sim-title="Edit Data Peserta Didik"
                  data-sim-values="<?= esc(json_encode([
                      'id' => (int) $s['id'], 'nis' => $s['nis'], 'nisn' => $s['nisn'],
                      'tgl_lahir' => $s['tgl_lahir'] ?? '2009-01-01', 'nama' => $s['nama'],
                      'jk' => $s['jk'], 'id_rombel' => (int) $s['id_rombel'],
                      'id_guru_wali' => (string) ($s['id_guru_wali'] ?? ''),
                      'nama_ortu' => $s['nama_ortu'] ?? '', 'no_wa_ortu' => $s['no_wa_ortu'] ?? '',
                  ]), 'attr') ?>">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <a href="<?= site_url('kartu/print?type=siswa&ids=' . (int) $s['id']) ?>" target="_blank" class="btn-icon-sm btn-soft-indigo" title="Cetak Kartu CR80"><i class="bi bi-credit-card-2-front"></i></a>
                <form action="<?= site_url('master/siswa/delete/' . (int) $s['id']) ?>" method="post" class="d-inline" data-confirm="Nonaktifkan siswa <?= esc($s['nama']) ?>?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn-icon-sm btn-soft-rose" title="Nonaktifkan"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah / Edit Siswa -->
<div class="modal fade" id="modalSiswa" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('master/siswa/store') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Peserta Didik</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">NIS (Kode Scan)</label><input type="text" name="nis" class="form-control font-mono-code" required></div>
        <div class="col-md-4"><label class="form-label">NISN (Verifikasi Ortu)</label><input type="text" name="nisn" class="form-control font-mono-code" required></div>
        <div class="col-md-4"><label class="form-label">Tanggal Lahir</label><input type="date" name="tgl_lahir" class="form-control" value="2009-05-01" required></div>
        <div class="col-md-8"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Jenis Kelamin</label><select name="jk" class="form-select"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
        <div class="col-md-6">
          <label class="form-label">Rombel (Wali Kelas)</label>
          <select name="id_rombel" class="form-select" required>
            <?php foreach (($rombels ?? []) as $rb): ?><option value="<?= (int) $rb['id'] ?>"><?= esc($rb['nama_rombel']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Guru Wali (Pendampingan Personal)</label>
          <select name="id_guru_wali" class="form-select">
            <option value="">-- Pilih Guru Wali --</option>
            <?php foreach (($gurus ?? []) as $g): ?><option value="<?= (int) $g['id'] ?>"><?= esc($g['nama']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Nama Orang Tua / Wali</label><input type="text" name="nama_ortu" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">No. WA Orang Tua</label><input type="text" name="no_wa_ortu" class="form-control font-mono-code" placeholder="0819..."></div>
        <div class="col-12"><label class="form-label">Foto 3x4 (Opsional)</label><input type="file" name="foto" class="form-control" accept="image/*"></div>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan Siswa</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const chks = () => Array.from(document.querySelectorAll('.siswa-chk'));
function updateSelectedCount() {
  document.getElementById('selectedCount').textContent = chks().filter(c => c.checked).length;
}
document.getElementById('checkAllSiswa')?.addEventListener('change', e => {
  chks().forEach(c => c.checked = e.target.checked);
  updateSelectedCount();
});
document.addEventListener('change', e => { if (e.target.classList.contains('siswa-chk')) updateSelectedCount(); });

function printSelectedCards() {
  const ids = chks().filter(c => c.checked).map(c => c.value);
  if (!ids.length) { Swal.fire({ toast: true, icon: 'warning', title: 'Centang minimal 1 siswa untuk dicetak.' }); return; }
  const cm = document.getElementById('crCodeMode').value;
  const sm = document.getElementById('crSideMode').value;
  window.open('<?= site_url('kartu/print') ?>?type=siswa&code_mode=' + cm + '&side_mode=' + sm + '&ids=' + ids.join(','), '_blank');
}
function printAllClassCards() {
  const cm = document.getElementById('crCodeMode').value;
  const sm = document.getElementById('crSideMode').value;
  const rb = '<?= (int) ($selectedRombel ?? 0) ?>';
  window.open('<?= site_url('kartu/print') ?>?type=siswa&code_mode=' + cm + '&side_mode=' + sm + (rb > 0 ? '&rombel=' + rb : ''), '_blank');
}
</script>
<?= $this->endSection() ?>
