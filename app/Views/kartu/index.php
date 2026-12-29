<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-credit-card-2-front text-primary"></i> Generator Cetak Kartu CR80</h2>
      </div>
      <div class="sim-card-body">
        <p class="small text-muted">Ukuran standar kartu PVC <strong>CR80 (85,6 × 53,98 mm)</strong> dengan kode warna: <span class="sim-badge sim-badge-indigo">Indigo: Siswa</span> <span class="sim-badge sim-badge-emerald">Emerald: Guru</span> <span class="sim-badge sim-badge-slate">Slate: Staf</span>.</p>
        <form action="<?= site_url('kartu/print') ?>" method="get" target="_blank">
          <div class="mb-3">
            <label class="form-label">Kelompok Warga</label>
            <select name="type" class="form-select">
              <option value="siswa">Peserta Didik (Siswa)</option>
              <option value="guru">Pendidik &amp; Staf (Guru/TU)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Filter Rombel (khusus Siswa)</label>
            <select name="rombel" class="form-select">
              <option value="">Semua Kelas</option>
              <?php foreach (($rombels ?? []) as $rb): ?><option value="<?= (int) $rb['id'] ?>"><?= esc($rb['nama_rombel']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="row g-2 mb-4">
            <div class="col-6">
              <label class="form-label">Format Kode</label>
              <select name="code_mode" class="form-select">
                <option value="both">Barcode + QR Code</option>
                <option value="barcode">Barcode Code-128</option>
                <option value="qr">QR Code Saja</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label">Sisi Cetak</label>
              <select name="side_mode" class="form-select">
                <option value="duplex">Bolak-Balik</option>
                <option value="front">Depan Saja</option>
              </select>
            </div>
          </div>
          <button type="submit" class="btn-sim btn-sim-primary w-100"><i class="bi bi-printer"></i> Buka Pratinjau &amp; Cetak Kartu CR80</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-eye text-success"></i> Pratinjau Desain Kartu CR80</h2>
      </div>
      <div class="sim-card-body d-flex flex-column align-items-center justify-content-center gap-3">
        <?php $sample = $siswa[0] ?? null; ?>
        <?php if ($sample): ?>
          <div class="cr80-card">
            <div class="cr80-header <?= esc($sample['theme_class']) ?>">
              <div style="display:flex;align-items:center;gap:6px">
                <img src="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>" alt="Logo" style="width:18px;height:18px;background:#fff;border-radius:4px;padding:1px">
                <span style="font-size:8.5pt;font-weight:800;letter-spacing:0.02em"><?= esc($settings['nama_sekolah'] ?? 'SMK NEGERI 1 MASBAGIK') ?></span>
              </div>
              <span style="font-size:6.5pt;font-weight:700;background:rgba(255,255,255,0.2);padding:2px 6px;border-radius:99px"><?= esc($sample['badge_label']) ?></span>
            </div>
            <div style="padding:3mm 3.5mm;display:flex;align-items:center;gap:3mm;flex:1">
              <div style="width:15mm;height:20mm;border-radius:2mm;background:#eef2ff;border:0.3mm solid #c7d2fe;display:flex;align-items:center;justify-content:center;color:#4f46e5;font-size:7pt;font-weight:700;flex-shrink:0">FOTO<br>3×4</div>
              <div style="flex:1;min-width:0;line-height:1.3">
                <div style="font-size:8.8pt;font-weight:800;color:#0f172a;text-transform:uppercase"><?= esc($sample['nama']) ?></div>
                <div style="font-size:6.8pt;color:#475569;font-family:monospace"><?= esc($sample['line1']) ?></div>
                <div style="font-size:7pt;color:#334155;font-weight:600"><?= esc($sample['line2']) ?></div>
                <div style="font-size:6.5pt;color:#64748b"><?= esc($sample['line3']) ?></div>
              </div>
              <div id="previewQr"></div>
            </div>
            <div style="padding:1.5mm 3.5mm 2mm;border-top:0.25mm solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;gap:2mm;background:#f8fafc">
              <div id="previewBarcode" style="width:46mm"></div>
              <div style="text-align:right;font-size:6pt;color:#64748b;line-height:1.2">
                <div style="font-weight:700;color:#334155">TA <?= esc($activeTa['nama'] ?? '2026/2027') ?></div>
                <div><?= esc($settings['masa_berlaku'] ?? 'Berlaku Selama Aktif') ?></div>
              </div>
            </div>
          </div>
          <div class="small text-muted">Scan code aktif: <span class="font-mono-code fw-bold"><?= esc($sample['scan_code']) ?></span> (terhubung ke E-Presensi, Lapor Guru, Bengkel &amp; Perpustakaan)</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
<?php if (! empty($sample)): ?>
JsBarcode('#previewBarcode', '<?= esc($sample['scan_code']) ?>', { height: 20, fontSize: 8 });
new QRCode('previewQr', { text: '<?= esc($sample['scan_code']) ?>', width: 48 });
<?php endif; ?>
</script>
<?= $this->endSection() ?>
