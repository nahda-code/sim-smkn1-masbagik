<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $kpis = $report['kpis']; $inds = $report['indikators']; ?>
<!-- 4 KPI BAN-PDM -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="sim-kpi-card">
      <div><div class="sim-kpi-label">K3 • Disiplin Gerbang</div><div class="sim-kpi-value"><?= number_format((float) $kpis['disiplin'], 1) ?>%</div><div class="sim-kpi-sub">Live Query E-Presensi</div></div>
      <div class="sim-kpi-icon sim-well-emerald"><i class="bi bi-shield-check"></i></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="sim-kpi-card">
      <div><div class="sim-kpi-label">K3 • Kasus BK Tertangani</div><div class="sim-kpi-value"><?= number_format((float) $kpis['kasus_bk'], 1) ?>%</div><div class="sim-kpi-sub">Live Query Validasi &amp; BK</div></div>
      <div class="sim-kpi-icon sim-well-indigo"><i class="bi bi-heart-pulse"></i></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="sim-kpi-card">
      <div><div class="sim-kpi-label">K1 • Perangkat &amp; Jurnal</div><div class="sim-kpi-value"><?= number_format((float) $kpis['jurnal'], 1) ?>%</div><div class="sim-kpi-sub">Live Query SIAKAD</div></div>
      <div class="sim-kpi-icon sim-well-amber"><i class="bi bi-mortarboard"></i></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="sim-kpi-card">
      <div><div class="sim-kpi-label">K2 • Utilisasi Sarpras</div><div class="sim-kpi-value"><?= number_format((float) $kpis['utilisasi'], 1) ?>%</div><div class="sim-kpi-sub">Live Query Bengkel &amp; Perpus</div></div>
      <div class="sim-kpi-icon sim-well-slate"><i class="bi bi-tools"></i></div>
    </div>
  </div>
</div>

<!-- Siklus PPEPP Switcher + Chart -->
<div class="sim-card mb-4">
  <div class="sim-card-header">
    <div class="sim-segmented">
      <a href="<?= site_url('spmi?stage=p1') ?>" class="sim-seg-btn <?= $stage === 'p1' ? 'active' : '' ?>"><i class="bi bi-1-circle"></i> P1 Penetapan</a>
      <a href="<?= site_url('spmi?stage=p2') ?>" class="sim-seg-btn <?= $stage === 'p2' ? 'active' : '' ?>"><i class="bi bi-2-circle"></i> P2 Pelaksanaan (Auto-Link)</a>
      <a href="<?= site_url('spmi?stage=e') ?>"  class="sim-seg-btn <?= $stage === 'e'  ? 'active' : '' ?>"><i class="bi bi-3-circle"></i> E Evaluasi (AMI)</a>
      <a href="<?= site_url('spmi?stage=p3') ?>" class="sim-seg-btn <?= $stage === 'p3' ? 'active' : '' ?>"><i class="bi bi-4-circle"></i> P3/P4 Pengendalian &amp; Peningkatan</a>
    </div>
    <a href="<?= site_url('spmi/asesor') ?>" class="btn-sim btn-soft-slate btn-sim-sm"><i class="bi bi-eye"></i> Pratinjau Mode Asesor (Read-Only)</a>
  </div>

  <?php if ($stage === 'p1'): ?>
    <div class="sim-card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="fw-bold">Standar &amp; Target Mutu 4 Komponen BAN-PDM</div>
        <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalStandar" data-sim-title="Tambah Standar Mutu (P1)"><i class="bi bi-plus-lg"></i> Tambah Standar</button>
      </div>
      <div class="row g-3">
        <?php foreach (($standars ?? []) as $st): ?>
          <div class="col-md-6">
            <div class="p-3 rounded-4 border bg-white h-100">
              <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                <span class="sim-badge sim-badge-indigo"><?= esc($st['komponen'] . ' • ' . $st['kode_standar']) ?></span>
                <div class="d-flex align-items-center gap-2">
                  <span class="small fw-semibold text-success"><?= esc($st['target_mutu']) ?></span>
                  <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Standar Mutu"
                    data-sim-edit="#modalStandar" data-sim-title="Edit Standar Mutu (P1)"
                    data-sim-values="<?= esc(json_encode([
                        'id' => (int) $st['id'], 'komponen' => $st['komponen'],
                        'kode_standar' => $st['kode_standar'], 'nama_standar' => $st['nama_standar'],
                        'target_mutu' => $st['target_mutu'], 'deskripsi' => $st['deskripsi'] ?? '',
                    ]), 'attr') ?>">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                </div>
              </div>
              <div class="fw-bold mb-1"><?= esc($st['nama_standar']) ?></div>
              <div class="small text-muted"><?= esc($st['deskripsi']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  <?php elseif ($stage === 'p2'): ?>
    <div class="sim-card-body">
      <div class="row g-4 align-items-center mb-4">
        <div class="col-lg-8">
          <h3 class="fw-bold fs-6 mb-3">Pemetaan Indikator BAN-PDM &amp; Auto-Link Live Query Database</h3>
          <div class="sim-table-wrap border rounded-3">
            <table class="sim-table">
              <thead><tr><th>Kode</th><th>Indikator BAN-PDM</th><th>Target</th><th>Live / Bukti</th><th class="text-end">Eviden</th></tr></thead>
              <tbody>
                <?php foreach ($inds as $ind): ?>
                  <tr>
                    <td class="font-mono-code fw-bold text-primary"><?= esc($ind['kode_indikator']) ?></td>
                    <td><div class="fw-semibold"><?= esc($ind['nama_indikator']) ?></div><div class="small text-muted"><?= esc($ind['live_sub']) ?></div></td>
                    <td class="font-mono-code"><?= number_format((float) $ind['target_nilai'], 0) ?> <?= esc($ind['satuan']) ?></td>
                    <td><span class="sim-badge <?= $ind['tercapai'] ? 'sim-badge-emerald' : 'sim-badge-amber' ?>"><?= esc($ind['live_label']) ?></span></td>
                    <td class="text-end">
                      <a href="<?= site_url('spmi/drilldown/' . $ind['metric_key']) ?>" class="btn-sim btn-soft-indigo btn-sim-sm">Live →</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="p-3 rounded-4 border bg-white">
            <div class="fw-bold small mb-2 text-center">Grafik Realisasi vs Target (%)</div>
            <canvas id="spmiChart" height="230"></canvas>
          </div>
        </div>
      </div>

      <!-- Arsip Dokumen Statis KSP/SK/SOP -->
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h3 class="fw-bold fs-6 mb-0">Arsip Dokumen Kebijakan Statis (KSP, SK &amp; SOP)</h3>
        <button type="button" class="btn-sim btn-soft-emerald btn-sim-sm" data-sim-create="#modalDok" data-sim-title="Unggah Dokumen Kebijakan (KSP/SK/SOP)"><i class="bi bi-upload"></i> Unggah Dokumen PDF</button>
      </div>
      <div class="row g-2">
        <?php foreach (($dokumens ?? []) as $d): ?>
          <div class="col-md-6">
            <div class="p-3 rounded-3 d-flex justify-content-between align-items-center gap-2" style="background:#f8fafc;border:1px solid #e2e8f0">
              <div>
                <span class="sim-badge sim-badge-indigo"><?= esc($d['kategori']) ?></span>
                <div class="fw-semibold small mt-1"><?= esc($d['judul_dokumen']) ?></div>
                <div class="font-mono-code text-muted" style="font-size:0.72rem"><?= esc($d['nomor_dokumen'] ?? '-') ?></div>
              </div>
              <div class="d-flex align-items-center gap-1 flex-shrink-0">
                <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Metadata Dokumen"
                  data-sim-edit="#modalDok" data-sim-title="Edit Dokumen Kebijakan"
                  data-sim-values="<?= esc(json_encode([
                      'id' => (int) $d['id'], 'kategori' => $d['kategori'],
                      'nomor_dokumen' => $d['nomor_dokumen'] ?? '', 'judul_dokumen' => $d['judul_dokumen'],
                  ]), 'attr') ?>">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <?php if (! empty($d['file_path'])): ?>
                  <a href="<?= site_url('files/' . $d['file_path']) ?>" target="_blank" class="btn-sim btn-soft-slate btn-sim-sm"><i class="bi bi-download"></i> Unduh</a>
                <?php else: ?>
                  <span class="sim-badge sim-badge-emerald">Disahkan</span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  <?php elseif ($stage === 'e'): ?>
    <div class="sim-card-body">
      <div class="fw-bold mb-3">Audit Mutu Internal (AMI) — Perbandingan Realisasi Live vs Target</div>
      <div class="sim-table-wrap border rounded-3">
        <table class="sim-table">
          <thead><tr><th>Indikator</th><th>Target</th><th>Realisasi Live</th><th>Gap</th><th>Status AMI</th></tr></thead>
          <tbody>
            <?php foreach ($inds as $ind): $gap = round((float) $ind['live_value'] - (float) $ind['target_nilai'], 1); ?>
              <tr>
                <td class="fw-semibold"><?= esc($ind['kode_indikator'] . ' — ' . $ind['nama_indikator']) ?></td>
                <td class="font-mono-code"><?= number_format((float) $ind['target_nilai'], 1) ?> <?= esc($ind['satuan']) ?></td>
                <td class="font-mono-code fw-bold"><?= number_format((float) $ind['live_value'], 1) ?> <?= esc($ind['satuan']) ?></td>
                <td class="font-mono-code <?= $gap >= 0 ? 'text-success' : 'text-danger' ?>"><?= $gap >= 0 ? '+' : '' ?><?= $gap ?></td>
                <td><span class="sim-badge <?= $gap >= 0 ? 'sim-badge-emerald' : 'sim-badge-rose' ?>"><?= $gap >= 0 ? 'Melampaui / Tercapai' : 'Perlu RTL' ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  <?php else: ?>
    <div class="sim-card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="fw-bold">Pengendalian &amp; Peningkatan Mutu (RTL per PIC &amp; Pengesahan Kepala Sekolah)</div>
        <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalRtl" data-sim-title="Tambah Rencana Tindak Lanjut (RTL)"><i class="bi bi-plus-lg"></i> Tambah RTL</button>
      </div>
      <div class="sim-table-wrap border rounded-3">
        <table class="sim-table">
          <thead><tr><th>Indikator</th><th>Temuan &amp; Rencana Tindak Lanjut</th><th>PIC &amp; Tenggat</th><th class="text-end">Aksi &amp; Pengesahan</th></tr></thead>
          <tbody>
            <?php foreach (($audits ?? []) as $au): ?>
              <tr>
                <td class="fw-semibold"><?= esc($au['kode_indikator'] . ' ' . $au['nama_indikator']) ?></td>
                <td>
                  <div class="small fw-semibold"><?= esc($au['temuan']) ?></div>
                  <div class="small text-muted mt-1">RTL: <?= esc($au['rencana_tindak_lanjut']) ?></div>
                </td>
                <td><div class="small fw-semibold"><?= esc($au['pic_nama']) ?></div><div class="font-mono-code small text-muted"><?= esc($au['tenggat']) ?></div></td>
                <td class="text-end">
                  <div class="sim-btn-cluster justify-content-end">
                    <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Temuan & RTL"
                      data-sim-edit="#modalRtl" data-sim-title="Edit Temuan AMI &amp; RTL"
                      data-sim-values="<?= esc(json_encode([
                          'id' => (int) $au['id'], 'id_indikator' => (int) $au['id_indikator'],
                          'temuan' => $au['temuan'], 'rencana_tindak_lanjut' => $au['rencana_tindak_lanjut'],
                          'pic_nama' => $au['pic_nama'], 'tenggat' => $au['tenggat'],
                      ]), 'attr') ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <?php if ((int) $au['disahkan_kepsek'] === 1): ?>
                      <span class="sim-badge sim-badge-emerald"><i class="bi bi-patch-check-fill"></i> Disahkan Kepsek</span>
                    <?php elseif ($canApproveKepsek): ?>
                      <form action="<?= site_url('spmi/rtl/approve/' . (int) $au['id']) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button class="btn-sim btn-soft-emerald btn-sim-sm"><i class="bi bi-check2-circle"></i> Sahkan Kepsek</button>
                      </form>
                    <?php else: ?>
                      <span class="sim-badge sim-badge-amber">Menunggu Kepsek</span>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</div>

<!-- Modals Standar, Dokumen, RTL -->
<div class="modal fade" id="modalStandar" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('spmi/standar/store') ?>" method="post"><?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Standar Mutu (P1)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-2 mb-3">
        <div class="col-4"><label class="form-label">Komponen</label><select name="komponen" class="form-select"><option>K1</option><option>K2</option><option>K3</option><option>K4</option></select></div>
        <div class="col-8"><label class="form-label">Kode Standar</label><input type="text" name="kode_standar" class="form-control" placeholder="STD-K1B" required></div>
      </div>
      <div class="mb-3"><label class="form-label">Nama Standar</label><input type="text" name="nama_standar" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Target Mutu</label><input type="text" name="target_mutu" class="form-control" required></div>
      <div class="mb-2"><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="2" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan</button></div>
  </form>
</div></div></div>

<div class="modal fade" id="modalDok" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('spmi/dokumen/store') ?>" method="post" enctype="multipart/form-data"><?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Unggah Dokumen Kebijakan (KSP/SK/SOP)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-2 mb-3">
        <div class="col-4"><label class="form-label">Kategori</label><select name="kategori" class="form-select"><option>KSP</option><option>SK</option><option>SOP</option><option>Lainnya</option></select></div>
        <div class="col-8"><label class="form-label">Nomor Dokumen</label><input type="text" name="nomor_dokumen" class="form-control" placeholder="421.5/..."></div>
      </div>
      <div class="mb-3"><label class="form-label">Judul Dokumen</label><input type="text" name="judul_dokumen" class="form-control" required></div>
      <div class="mb-2"><label class="form-label">Berkas PDF (kosongkan saat edit jika tetap)</label><input type="file" name="file_dokumen" class="form-control" accept=".pdf,.doc,.docx"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-emerald">Simpan</button></div>
  </form>
</div></div></div>

<div class="modal fade" id="modalRtl" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('spmi/rtl/store') ?>" method="post"><?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Rencana Tindak Lanjut (RTL)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3"><label class="form-label">Indikator</label><select name="id_indikator" class="form-select"><?php foreach ($inds as $ind): ?><option value="<?= (int) $ind['id'] ?>"><?= esc($ind['kode_indikator'] . ' — ' . $ind['nama_indikator']) ?></option><?php endforeach; ?></select></div>
      <div class="mb-3"><label class="form-label">Temuan Audit</label><textarea name="temuan" rows="2" class="form-control" required></textarea></div>
      <div class="mb-3"><label class="form-label">Rencana Tindak Lanjut</label><textarea name="rencana_tindak_lanjut" rows="2" class="form-control" required></textarea></div>
      <div class="row g-2">
        <div class="col-6"><label class="form-label">PIC</label><input type="text" name="pic_nama" class="form-control" required></div>
        <div class="col-6"><label class="form-label">Tenggat</label><input type="date" name="tenggat" class="form-control" value="<?= date('Y-m-d', strtotime('+14 days')) ?>"></div>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan RTL</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($stage === 'p2'):
  $tMap = [];
  foreach ($inds as $ind) { $tMap[$ind['metric_key']] = (float) $ind['target_nilai']; }
?>
<script>
const ctx = document.getElementById('spmiChart');
if (ctx && window.Chart) {
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Disiplin', 'Kasus BK', 'Jurnal/Prgkt', 'Utilisasi'],
      datasets: [
        { label: 'Realisasi (%)', data: [<?= (float) $kpis['disiplin'] ?>, <?= (float) $kpis['kasus_bk'] ?>, <?= (float) $kpis['jurnal'] ?>, <?= (float) $kpis['utilisasi'] ?>], backgroundColor: ['#10b981', '#4f46e5', '#f59e0b', '#64748b'], borderRadius: 8 },
        { label: 'Target (%)', data: [<?= $tMap['presensi_disiplin_rate'] ?? 90 ?>, <?= $tMap['bk_penanganan_rate'] ?? 95 ?>, <?= $tMap['siakad_jurnal_perangkat_rate'] ?? 85 ?>, <?= $tMap['sarpras_utilisasi_rate'] ?? 50 ?>], backgroundColor: 'rgba(148,163,184,0.28)', borderRadius: 8 }
      ]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, max: 100 } } }
  });
}
</script>
<?php endif; ?>
<?= $this->endSection() ?>
