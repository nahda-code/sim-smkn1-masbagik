<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card">
  <div class="sim-card-header">
    <div>
      <h2 class="sim-card-title"><i class="bi bi-whatsapp text-success"></i> Antrean Pengiriman WhatsApp (wa_outbox)</h2>
      <div class="text-muted small">
        Mode saat ini:
        <span class="sim-badge <?= (int) ($cfg['wa_simulation_mode'] ?? 1) === 1 ? 'sim-badge-amber' : 'sim-badge-emerald' ?>">
          <?= (int) ($cfg['wa_simulation_mode'] ?? 1) === 1 ? 'Simulasi Lokal (Aman Demo)' : 'REST API Live (' . esc($cfg['wa_provider'] ?? 'fonnte') . ')' ?>
        </span>
      </div>
    </div>
    <div class="sim-btn-cluster">
      <a href="<?= site_url('presensi/pengaturan') ?>" class="btn-sim btn-sim-outline btn-sim-sm">
        <i class="bi bi-sliders"></i> Atur WA Gateway
      </a>
      <form action="<?= site_url('wa/process') ?>" method="post" class="m-0">
        <?= csrf_field() ?>
        <button type="submit" class="btn-sim btn-sim-emerald btn-sim-sm">
          <i class="bi bi-send-check"></i> Proses Antrean Sekarang (cron_wa)
        </button>
      </form>
    </div>
  </div>

  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead>
        <tr>
          <th>#</th>
          <th>Penerima</th>
          <th>Kategori</th>
          <th>Isi Pesan</th>
          <th>Status</th>
          <th>Waktu</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($rows ?? []) as $r): ?>
          <tr>
            <td class="font-mono-code"><?= (int) $r['id'] ?></td>
            <td>
              <div class="fw-semibold"><?= esc($r['nama_penerima'] ?: '-') ?></div>
              <div class="font-mono-code text-muted"><?= esc($r['tujuan']) ?></div>
            </td>
            <td><span class="sim-badge sim-badge-slate"><?= esc($r['kategori']) ?></span></td>
            <td style="max-width:420px"><?= esc($r['pesan']) ?></td>
            <td><span class="sim-badge <?= sim_badge_class((string) $r['status']) ?>"><?= esc($r['status']) ?></span></td>
            <td class="font-mono-code text-muted"><?= esc($r['sent_at'] ?: $r['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
