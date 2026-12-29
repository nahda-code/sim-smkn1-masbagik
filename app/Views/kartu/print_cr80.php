<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Cetak Kartu Warga CR80 — SMKN 1 Masbagik</title>
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/sim-theme.css') ?>">
  <style>
    @page { size: A4; margin: 10mm; }
    .cr80-grid { display: flex; flex-wrap: wrap; gap: 6mm; justify-content: flex-start; }
  </style>
</head>
<body class="p-4">
  <div class="no-print sim-card p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div>
      <div class="fw-bold">Pratinjau Cetak Kartu Warga CR80 (<?= count($cards ?? []) ?> kartu)</div>
      <div class="text-muted small">Ukuran presisi 85,6 × 53,98 mm • Kode: <?= esc($codeMode) ?> • Sisi: <?= esc($sideMode) ?></div>
    </div>
    <div class="sim-btn-cluster">
      <button type="button" class="btn-sim btn-sim-outline btn-sim-sm" onclick="window.close()"><i class="bi bi-x-lg"></i> Tutup</button>
      <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
    </div>
  </div>

  <div class="cr80-grid">
    <?php foreach (($cards ?? []) as $idx => $c): ?>
      <div class="cr80-card">
        <div class="cr80-header <?= esc($c['theme_class']) ?>">
          <div style="display:flex;align-items:center;gap:5px">
            <img src="<?= base_url('assets/img/logo-smkn1-masbagik.png') ?>" alt="Logo" style="width:16px;height:16px;background:#fff;border-radius:3px;padding:1px">
            <span style="font-size:8pt;font-weight:800"><?= esc($settings['nama_sekolah'] ?? 'SMK NEGERI 1 MASBAGIK') ?></span>
          </div>
          <span style="font-size:6pt;font-weight:700;background:rgba(255,255,255,0.22);padding:1.5px 5px;border-radius:99px"><?= esc($c['badge_label']) ?></span>
        </div>
        <div style="padding:2.5mm 3mm;display:flex;align-items:center;gap:2.5mm;flex:1">
          <?php if (! empty($c['foto'])): ?>
            <img src="<?= site_url('files/' . $c['foto']) ?>" alt="Foto" style="width:14mm;height:19mm;object-fit:cover;border-radius:2mm;border:0.3mm solid #cbd5e1;flex-shrink:0">
          <?php else: ?>
            <div style="width:14mm;height:19mm;border-radius:2mm;background:#f1f5f9;border:0.3mm solid #cbd5e1;display:flex;align-items:center;justify-content:center;font-size:6.5pt;color:#64748b;font-weight:700;flex-shrink:0">FOTO</div>
          <?php endif; ?>
          <div style="flex:1;min-width:0;line-height:1.28">
            <div style="font-size:8.2pt;font-weight:800;color:#0f172a;text-transform:uppercase"><?= esc($c['nama']) ?></div>
            <div style="font-size:6.4pt;color:#475569;font-family:monospace"><?= esc($c['line1']) ?></div>
            <div style="font-size:6.6pt;color:#334155;font-weight:600"><?= esc($c['line2']) ?></div>
            <div style="font-size:6.2pt;color:#64748b"><?= esc($c['line3']) ?></div>
          </div>
          <?php if ($codeMode === 'both' || $codeMode === 'qr'): ?>
            <div class="js-qr" data-code="<?= esc($c['scan_code']) ?>"></div>
          <?php endif; ?>
        </div>
        <div style="padding:1.2mm 3mm 1.8mm;border-top:0.25mm solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;background:#f8fafc">
          <?php if ($codeMode === 'both' || $codeMode === 'barcode'): ?>
            <div class="js-bc" data-code="<?= esc($c['scan_code']) ?>" style="width:45mm"></div>
          <?php else: ?>
            <div class="font-mono-code" style="font-size:7pt"><?= esc($c['scan_code']) ?></div>
          <?php endif; ?>
          <div style="text-align:right;font-size:5.8pt;color:#64748b;line-height:1.2">
            <div style="font-weight:700;color:#334155">TA <?= esc($activeTa['nama'] ?? '2026/2027') ?></div>
            <div><?= esc($settings['masa_berlaku'] ?? 'Berlaku Selama Aktif') ?></div>
          </div>
        </div>
      </div>

      <?php if ($sideMode === 'duplex'): ?>
        <div class="cr80-card" style="background:linear-gradient(180deg,#ffffff 0%,#f8fafc 100%)">
          <div class="cr80-header <?= esc($c['theme_class']) ?>">
            <span style="font-size:7.5pt;font-weight:800">TATA TERTIB &amp; PENGGUNAAN KARTU</span>
            <span style="font-size:6pt;font-family:monospace"><?= esc($c['scan_code']) ?></span>
          </div>
          <div style="padding:3mm 4mm;font-size:6.3pt;color:#334155;line-height:1.4;flex:1">
            <div>1. Wajib dibawa setiap hari untuk E-Presensi Gerbang SMKN 1 Masbagik.</div>
            <div>2. Digunakan sebagai identitas peminjaman alat Bengkel &amp; buku Perpustakaan.</div>
            <div>3. <?= esc($settings['catatan_belakang'] ?? 'Jika menemukan kartu ini, harap kembalikan ke TU SMKN 1 Masbagik.') ?></div>
          </div>
          <div style="padding:1.5mm 4mm 2.5mm;display:flex;justify-content:space-between;align-items:flex-end;font-size:6pt;color:#475569">
            <div><?= esc($settings['alamat_sekolah'] ?? 'Masbagik, Lombok Timur') ?></div>
            <div style="text-align:right">
              <div>Kepala Sekolah,</div>
              <div style="font-weight:700;color:#0f172a;margin-top:3mm"><?= esc($settings['kepala_sekolah'] ?? 'Makbuludin, S.Pd., M.Pd.') ?></div>
            </div>
          </div>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>

  <script src="<?= base_url('assets/js/sim-vendor-kit.js') ?>"></script>
  <script>
    document.querySelectorAll('.js-bc').forEach(el => JsBarcode(el, el.dataset.code, { height: 18, fontSize: 8 }));
    document.querySelectorAll('.js-qr').forEach(el => new QRCode(el, { text: el.dataset.code, width: 44 }));
  </script>
</body>
</html>
