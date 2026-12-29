<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4 mb-4">
  <!-- Panel Kiri: Sirkulasi Double-Scan -->
  <div class="col-lg-5">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-upc-scan text-primary"></i> Sirkulasi Double-Scan (<?= $mode === 'perpus' ? 'Perpustakaan' : 'Bengkel &amp; Sarpras' ?>)</h2>
      </div>
      <div class="sim-card-body">
        <form action="<?= site_url('sarpras/borrow') ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="mode" value="<?= esc($mode) ?>">
          <div class="mb-3">
            <label class="form-label">1. Scan Kartu Warga (NIS Siswa / NIP Guru)</label>
            <input type="text" name="citizen_code" class="form-control font-mono-code" placeholder="Contoh: 2026001" required>
          </div>
          <div class="mb-3">
            <label class="form-label">2. Scan Beruntun Barcode <?= $mode === 'perpus' ? 'Buku' : 'Alat Praktik' ?> (pisahkan koma/spasi)</label>
            <textarea name="item_codes" id="scanItemsBox" rows="3" class="form-control font-mono-code" placeholder="<?= $mode === 'perpus' ? 'BUKU-0421, BUKU-0488' : 'INV-TKJ-014, INV-TKJ-022' ?>" required></textarea>
            <div class="small text-muted mt-1">Klik tombol "+" di tabel sebelah kanan untuk menambahkan kode barcode dengan cepat.</div>
          </div>
          <div class="mb-4">
            <label class="form-label">Batas Pengembalian</label>
            <input type="datetime-local" name="batas_kembali" class="form-control font-mono-code" value="<?= date('Y-m-d\T15:00') ?>" required>
          </div>
          <button type="submit" class="btn-sim btn-sim-primary btn-sim-lg w-100">
            <i class="bi bi-box-arrow-up-right"></i> Simpan Peminjaman Double-Scan
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Panel Kanan: Master Aset / Katalog Buku & Stiker Barcode -->
  <div class="col-lg-7">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi <?= $mode === 'perpus' ? 'bi-book text-success' : 'bi-tools text-warning' ?>"></i> Master <?= $mode === 'perpus' ? 'Katalog Buku' : 'Aset Bengkel &amp; Sarana' ?></h2>
        <div class="sim-btn-cluster">
          <button type="button" class="btn-sim btn-soft-indigo btn-sim-sm" onclick="printSelectedStickers()"><i class="bi bi-upc"></i> Cetak Stiker Terpilih</button>
          <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalBarang" data-sim-title="Tambah <?= $mode === 'perpus' ? 'Buku Perpustakaan' : 'Alat Praktik / Aset' ?>"><i class="bi bi-plus-lg"></i> Tambah Item</button>
        </div>
      </div>
      <div class="sim-table-wrap">
        <table class="sim-table" data-sim-dt>
          <thead>
            <tr>
              <th data-nosort="1" style="width:32px"><input type="checkbox" class="form-check-input" id="chkAllAset"></th>
              <th>Kode Barcode</th>
              <th>Nama Aset / Buku</th>
              <th>Unit</th>
              <th>Stok</th>
              <th class="text-end" data-nosort="1">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (($barangs ?? []) as $b): ?>
              <tr>
                <td><input type="checkbox" class="form-check-input aset-chk" value="<?= (int) $b['id'] ?>"></td>
                <td><span class="sim-badge sim-badge-indigo font-mono-code"><?= esc($b['kode_barcode']) ?></span></td>
                <td><div class="fw-semibold"><?= esc($b['nama_barang']) ?></div><div class="small text-muted"><?= esc($b['lokasi_rak'] ?? '-') ?></div></td>
                <td class="small"><?= esc($b['nama_unit']) ?></td>
                <td>
                  <span class="sim-badge <?= (int) $b['stok_tersedia'] > 0 ? 'sim-badge-emerald' : 'sim-badge-rose' ?>">
                    <?= (int) $b['stok_tersedia'] ?> / <?= (int) $b['stok_total'] ?>
                  </span>
                </td>
                <td class="text-end">
                  <div class="btn-icon-group">
                    <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Aset / Buku"
                      data-sim-edit="#modalBarang" data-sim-title="Edit <?= $mode === 'perpus' ? 'Katalog Buku' : 'Aset / Alat Praktik' ?>"
                      data-sim-values="<?= esc(json_encode([
                          'id' => (int) $b['id'], 'id_unit' => (int) $b['id_unit'],
                          'kode_barcode' => $b['kode_barcode'], 'nama_barang' => $b['nama_barang'],
                          'stok_total' => (int) $b['stok_total'], 'kategori' => $b['kategori'] ?? '',
                          'lokasi_rak' => $b['lokasi_rak'] ?? '',
                      ]), 'attr') ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" class="btn-icon-sm btn-soft-emerald" title="Masukkan ke keranjang scan" onclick="addBarcode('<?= esc($b['kode_barcode'], 'js') ?>')"><i class="bi bi-plus-lg"></i></button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Sirkulasi Peminjaman Aktif & Riwayat -->
<div class="sim-card">
  <div class="sim-card-header">
    <h3 class="sim-card-title"><i class="bi bi-arrow-left-right text-primary"></i> Transaksi Sirkulasi &amp; Pengembalian Kondisi Fisik</h3>
    <?php if ($mode !== 'perpus'): ?>
      <a href="<?= site_url('sarpras/maintenance') ?>" class="btn-sim btn-soft-amber btn-sim-sm"><i class="bi bi-wrench-adjustable"></i> Log Pemeliharaan</a>
    <?php endif; ?>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead><tr><th>Kode</th><th>Peminjam</th><th>Daftar Barang/Buku</th><th>Batas Kembali</th><th>Status</th><th class="text-end" data-nosort="1">Pengembalian</th></tr></thead>
      <tbody>
        <?php foreach (($peminjamans ?? []) as $p):
          $dets = $detailsByPinjam[(int) $p['id']] ?? [];
        ?>
          <tr>
            <td class="font-mono-code small fw-bold"><?= esc($p['kode_transaksi']) ?></td>
            <td><div class="fw-semibold"><?= esc($p['peminjam_nama']) ?></div><div class="small text-muted"><?= esc($p['peminjam_unit']) ?> • <?= esc($p['peminjam_kode']) ?></div></td>
            <td>
              <?php foreach ($dets as $d): ?>
                <div class="small">
                  <span class="font-mono-code fw-semibold"><?= esc($d['kode_barcode']) ?></span> <?= esc($d['nama_barang']) ?>
                  <?php if ($d['status_kembali'] === 'kembali'): ?>
                    <span class="sim-badge <?= sim_badge_class((string) $d['kondisi_kembali']) ?>"><?= esc($d['kondisi_kembali']) ?></span>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </td>
            <td class="font-mono-code small"><?= esc($p['batas_kembali']) ?></td>
            <td><span class="sim-badge <?= sim_badge_class((string) $p['status']) ?>"><?= esc($p['status']) ?></span></td>
            <td class="text-end">
              <?php if ($p['status'] !== 'selesai'): ?>
                <button type="button" class="btn-sim btn-soft-emerald btn-sim-sm" data-bs-toggle="modal" data-bs-target="#modalRet<?= (int) $p['id'] ?>">
                  <i class="bi bi-box-arrow-in-left"></i> Terima Kembali
                </button>
              <?php else: ?>
                <span class="small text-muted">Tuntas</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modals Pengembalian per Transaksi Aktif -->
<?php foreach (($peminjamans ?? []) as $p): if ($p['status'] === 'selesai') continue; $dets = $detailsByPinjam[(int) $p['id']] ?? []; ?>
<div class="modal fade" id="modalRet<?= (int) $p['id'] ?>" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('sarpras/return/' . (int) $p['id']) ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="mode" value="<?= esc($mode) ?>">
    <div class="modal-header"><h5 class="modal-title fw-bold">Pengembalian &amp; Cek Kondisi — <?= esc($p['peminjam_nama']) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <?php foreach ($dets as $d): if ($d['status_kembali'] === 'kembali') continue; ?>
        <div class="p-3 rounded-3 mb-2" style="background:#f8fafc;border:1px solid #e2e8f0">
          <div class="fw-bold small mb-2"><span class="font-mono-code text-primary"><?= esc($d['kode_barcode']) ?></span> — <?= esc($d['nama_barang']) ?></div>
          <div class="row g-2">
            <div class="col-md-5">
              <select name="kondisi[<?= (int) $d['id'] ?>]" class="form-select form-select-sm">
                <option value="Baik">Baik (Kembalikan ke stok)</option>
                <option value="Rusak Ringan">Rusak Ringan (Masuk Maintenance)</option>
                <option value="Rusak Berat">Rusak Berat (Masuk Maintenance)</option>
                <option value="Hilang">Hilang (Catat Berita Acara)</option>
              </select>
            </div>
            <div class="col-md-7">
              <input type="text" name="catatan[<?= (int) $d['id'] ?>]" class="form-control form-control-sm" placeholder="Catatan kondisi fisik (opsional)">
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-emerald">Simpan Pengembalian</button></div>
  </form>
</div></div></div>
<?php endforeach; ?>

<!-- Modal Tambah Aset / Buku -->
<div class="modal fade" id="modalBarang" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('sarpras/barang/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <input type="hidden" name="mode" value="<?= esc($mode) ?>">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tambah <?= $mode === 'perpus' ? 'Buku Perpustakaan' : 'Alat Praktik / Aset' ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3">
        <label class="form-label">Unit</label>
        <select name="id_unit" class="form-select" required>
          <?php foreach (($units ?? []) as $u): ?><option value="<?= (int) $u['id'] ?>"><?= esc($u['nama_unit']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="row g-2 mb-3">
        <div class="col-6"><label class="form-label">Kode Barcode Unik</label><input type="text" name="kode_barcode" class="form-control font-mono-code" placeholder="<?= $mode === 'perpus' ? 'BUKU-0501' : 'INV-TKJ-030' ?>" required></div>
        <div class="col-6"><label class="form-label">Stok Total</label><input type="number" name="stok_total" class="form-control" value="5" min="1" required></div>
      </div>
      <div class="mb-3"><label class="form-label">Nama Barang / Judul Buku</label><input type="text" name="nama_barang" class="form-control" required></div>
      <div class="row g-2">
        <div class="col-6"><label class="form-label">Kategori</label><input type="text" name="kategori" class="form-control" placeholder="Alat Praktik / Buku"></div>
        <div class="col-6"><label class="form-label">Lokasi Rak / Lemari</label><input type="text" name="lokasi_rak" class="form-control" placeholder="Rak A1"></div>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function addBarcode(code) {
  const box = document.getElementById('scanItemsBox');
  const existing = box.value.split(/[\s,;]+/).filter(Boolean);
  if (!existing.includes(code)) {
    existing.push(code);
    box.value = existing.join(', ');
  }
  Swal.fire({ toast: true, icon: 'info', title: code + ' ditambahkan ke daftar scan.' });
}
document.getElementById('chkAllAset')?.addEventListener('change', e => {
  document.querySelectorAll('.aset-chk').forEach(c => c.checked = e.target.checked);
});
function printSelectedStickers() {
  const ids = Array.from(document.querySelectorAll('.aset-chk')).filter(c => c.checked).map(c => c.value);
  window.open('<?= site_url('sarpras/stiker') ?>' + (ids.length ? '?ids=' + ids.join(',') : ''), '_blank');
}
</script>
<?= $this->endSection() ?>
