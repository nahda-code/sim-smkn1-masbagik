<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $kpis = $report['kpis']; $inds = $report['indikators']; ?>
<div class="sim-card mb-4">
  <div class="sim-card-body py-3">
    <form method="get" class="sim-toolbar">
      <div class="fw-bold"><i class="bi bi-calendar-range text-primary me-1"></i> Uji Petik Rentang Tanggal Bebas (Live Query)</div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <input type="date" name="from" value="<?= esc($from) ?>" class="form-control form-control-sm" style="width:auto">
        <span class="small text-muted">s.d</span>
        <input type="date" name="to" value="<?= esc($to) ?>" class="form-control form-control-sm" style="width:auto">
        <button type="submit" class="btn-sim btn-sim-primary btn-sim-sm"><i class="bi bi-search"></i> Tarik Data Uji Petik</button>
      </div>
    </form>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">Disiplin Kehadiran</div><div class="sim-kpi-value"><?= number_format((float) $kpis['disiplin'], 1) ?>%</div></div><div class="sim-kpi-icon sim-well-emerald"><i class="bi bi-shield-check"></i></div></div></div>
  <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">Kasus BK Tertangani</div><div class="sim-kpi-value"><?= number_format((float) $kpis['kasus_bk'], 1) ?>%</div></div><div class="sim-kpi-icon sim-well-indigo"><i class="bi bi-heart-pulse"></i></div></div></div>
  <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">Perangkat &amp; Jurnal</div><div class="sim-kpi-value"><?= number_format((float) $kpis['jurnal'], 1) ?>%</div></div><div class="sim-kpi-icon sim-well-amber"><i class="bi bi-mortarboard"></i></div></div></div>
  <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">Utilisasi Bengkel/Prps</div><div class="sim-kpi-value"><?= number_format((float) $kpis['utilisasi'], 1) ?>%</div></div><div class="sim-kpi-icon sim-well-slate"><i class="bi bi-tools"></i></div></div></div>
</div>

<div class="sim-card">
  <div class="sim-card-header">
    <h2 class="sim-card-title"><i class="bi bi-patch-check text-primary"></i> Bukti Objektif Akreditasi BAN-PDM (<?= esc($from) ?> s.d <?= esc($to) ?>)</h2>
    <span class="sim-badge sim-badge-slate"><i class="bi bi-lock"></i> 100% Read-Only</span>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table">
      <thead><tr><th>Kode</th><th>Indikator</th><th>Target</th><th>Realisasi Periode Uji Petik</th><th class="text-end">Uji Petik Bukti</th></tr></thead>
      <tbody>
        <?php foreach ($inds as $ind): ?>
          <tr>
            <td class="font-mono-code fw-bold"><?= esc($ind['kode_indikator']) ?></td>
            <td><div class="fw-semibold"><?= esc($ind['nama_indikator']) ?></div><div class="small text-muted"><?= esc($ind['live_sub']) ?></div></td>
            <td class="font-mono-code"><?= number_format((float) $ind['target_nilai'], 0) ?> <?= esc($ind['satuan']) ?></td>
            <td><span class="sim-badge <?= $ind['tercapai'] ? 'sim-badge-emerald' : 'sim-badge-amber' ?>"><?= esc($ind['live_label']) ?></span></td>
            <td class="text-end">
              <a href="<?= site_url('spmi/drilldown/' . $ind['metric_key'] . '?from=' . urlencode($from) . '&to=' . urlencode($to)) ?>" class="btn-sim btn-soft-indigo btn-sim-sm">
                <i class="bi bi-table"></i> Lihat Bukti Riil →
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
