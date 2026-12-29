<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card">
  <div class="sim-card-header">
    <div>
      <h2 class="sim-card-title"><i class="bi bi-database-check text-primary"></i> <?= esc($drill['title']) ?></h2>
      <div class="small text-muted">Menampilkan <?= count($drill['rows'] ?? []) ?> catatan transaksi riil<?= $from ? ' (' . esc($from) . ' s.d ' . esc($to) . ')' : '' ?></div>
    </div>
    <a href="<?= site_url(($isAsesor ?? false) ? 'spmi/asesor' : 'spmi?stage=p2') ?>" class="btn-sim btn-sim-outline btn-sim-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead>
        <tr>
          <?php foreach (($drill['columns'] ?? []) as $col): ?><th><?= esc($col) ?></th><?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($drill['rows'] ?? []) as $row): ?>
          <tr>
            <?php foreach ($row as $val): ?><td><?= esc((string) ($val ?? '-')) ?></td><?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
