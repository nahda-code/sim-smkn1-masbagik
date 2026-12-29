<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card">
  <div class="sim-card-header">
    <h2 class="sim-card-title"><i class="bi bi-wrench-adjustable text-warning"></i> Log Pemeliharaan &amp; Perbaikan Aset</h2>
    <a href="<?= site_url('sarpras') ?>" class="btn-sim btn-soft-indigo btn-sim-sm"><i class="bi bi-arrow-left"></i> Kembali ke Sarpras</a>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead><tr><th>Tanggal</th><th>Barcode &amp; Aset</th><th>Unit</th><th>Kondisi</th><th>Deskripsi</th><th>Status</th><th class="text-end" data-nosort="1">Aksi</th></tr></thead>
      <tbody>
        <?php foreach (($rows ?? []) as $m): ?>
          <tr>
            <td class="font-mono-code"><?= esc($m['tanggal_lapor']) ?></td>
            <td><div class="font-mono-code fw-bold text-primary"><?= esc($m['kode_barcode']) ?></div><div><?= esc($m['nama_barang']) ?></div></td>
            <td><?= esc($m['nama_unit'] ?? '-') ?></td>
            <td><span class="sim-badge <?= sim_badge_class((string) $m['jenis_kerusakan']) ?>"><?= esc($m['jenis_kerusakan']) ?></span></td>
            <td><?= esc($m['deskripsi']) ?></td>
            <td><span class="sim-badge <?= sim_badge_class((string) $m['status']) ?>"><?= esc($m['status']) ?></span></td>
            <td class="text-end">
              <?php if ($m['status'] !== 'selesai'): ?>
                <form action="<?= site_url('sarpras/maintenance/resolve/' . (int) $m['id']) ?>" method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn-sim btn-soft-emerald btn-sim-sm"><i class="bi bi-check2-circle"></i> Tandai Selesai &amp; Pulihkan Stok</button>
                </form>
              <?php else: ?>
                <span class="small text-muted">Selesai <?= esc($m['resolved_at']) ?></span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
