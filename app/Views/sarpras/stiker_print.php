<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Cetak Stiker Barcode Aset &amp; Buku — SMKN 1 Masbagik</title>
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/sim-theme.css') ?>">
  <style>
    .stiker-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(62mm, 1fr)); gap: 5mm; }
    .stiker-box { border: 1px dashed #94a3b8; border-radius: 8px; padding: 3.5mm; background: #fff; text-align: center; page-break-inside: avoid; }
  </style>
</head>
<body class="p-4">
  <div class="no-print sim-card p-3 mb-4 d-flex justify-content-between align-items-center">
    <div class="fw-bold">Generator Stiker Barcode Aset &amp; Buku (<?= count($items ?? []) ?> stiker)</div>
    <div class="sim-btn-cluster">
      <button type="button" class="btn-sim btn-sim-outline btn-sim-sm" onclick="window.close()">Tutup</button>
      <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Stiker</button>
    </div>
  </div>
  <div class="stiker-grid">
    <?php foreach (($items ?? []) as $it): ?>
      <div class="stiker-box">
        <div style="font-size:7pt;font-weight:800;color:#4f46e5">SMKN 1 MASBAGIK • <?= esc($it['nama_unit'] ?? '') ?></div>
        <div style="font-size:8pt;font-weight:700;margin:2px 0 4px"><?= esc($it['nama_barang']) ?></div>
        <div class="js-stiker-bc" data-code="<?= esc($it['kode_barcode']) ?>"></div>
      </div>
    <?php endforeach; ?>
  </div>
  <script src="<?= base_url('assets/js/sim-vendor-kit.js') ?>"></script>
  <script>
    document.querySelectorAll('.js-stiker-bc').forEach(el => JsBarcode(el, el.dataset.code, { height: 24, fontSize: 10 }));
  </script>
</body>
</html>
