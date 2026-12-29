<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-5">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-qr-code-scan text-success"></i> Kios Scan Gerbang (&lt;100 ms)</h2>
        <span class="sim-badge sim-badge-indigo font-mono-code" id="liveClock">--:--:-- WITA</span>
      </div>
      <div class="sim-card-body">
        <form id="scanForm" action="<?= site_url('presensi/scan/process') ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="method" id="scanMethod" value="usb_scanner">
          <label class="form-label" for="scanCode">Scanner USB / Bluetooth atau NIS Siswa</label>
          <div class="input-group mb-3">
            <span class="input-group-text bg-white"><i class="bi bi-upc-scan text-primary"></i></span>
            <input type="text" name="code" id="scanCode" class="form-control form-control-lg font-mono-code" placeholder="Arahkan scanner / ketik 2026001..." autofocus required>
            <button type="submit" class="btn-sim btn-sim-primary"><i class="bi bi-lightning-fill"></i> Proses</button>
          </div>
        </form>

        <div class="sim-btn-cluster mb-3">
          <button type="button" class="btn-sim btn-soft-indigo btn-sim-sm" id="btnToggleCam">
            <i class="bi bi-camera-video"></i> Aktifkan Kamera HP
          </button>
          <button type="button" class="btn-sim btn-soft-slate btn-sim-sm" data-bs-toggle="modal" data-bs-target="#modalManualScan">
            <i class="bi bi-keyboard"></i> Input Manual Lupa Kartu
          </button>
        </div>

        <div id="qrReaderBox" class="d-none mb-3 rounded-3 overflow-hidden border">
          <div id="qrReader" style="width:100%"></div>
        </div>

        <!-- Feedback Panel -->
        <div id="scanFeedback" class="p-4 rounded-4 text-center" style="background:#f8fafc;border:1.5px dashed #cbd5e1">
          <div class="sim-well-emerald mx-auto mb-2" style="width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.35rem">
            <i class="bi bi-broadcast"></i>
          </div>
          <div class="fw-bold">Siap Menerima Scan Kartu Warga</div>
          <div class="small text-muted">Batas tepat waktu: <strong><?= esc($cfg['jam_masuk_batas'] ?? '07:15') ?> WITA</strong> • Jam pulang: <strong><?= esc($cfg['jam_pulang_mulai'] ?? '14:00') ?> WITA</strong></div>
        </div>

        <hr class="my-4">
        <form action="<?= site_url('presensi/close-alfa') ?>" method="post" data-confirm="Tandai seluruh siswa aktif non-PKL yang belum hadir/izin hari ini sebagai Alfa dan kirim WA ke orang tua?">
          <?= csrf_field() ?>
          <input type="hidden" name="tanggal" value="<?= date('Y-m-d') ?>">
          <button type="submit" class="btn-sim btn-soft-rose btn-sim-sm w-100">
            <i class="bi bi-calendar-x"></i> Tutup Presensi Hari Ini (Tandai Alfa &amp; Antre WA)
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-list-check text-primary"></i> Log Scan Hari Ini (<?= date('d M Y') ?>)</h2>
        <a href="<?= site_url('presensi/rekap') ?>" class="btn-sim btn-soft-indigo btn-sim-sm">Buka Rekap Lengkap <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="sim-table-wrap">
        <table class="sim-table">
          <thead><tr><th>Siswa</th><th>Kelas</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr></thead>
          <tbody id="liveScanBody">
            <?php foreach (($logs ?? []) as $l): ?>
              <tr>
                <td><div class="fw-semibold"><?= esc($l['nama']) ?></div><div class="font-mono-code text-muted"><?= esc($l['nis']) ?></div></td>
                <td><?= esc($l['nama_rombel'] ?? '-') ?></td>
                <td class="font-mono-code"><?= esc($l['jam_masuk'] ?? '-') ?></td>
                <td class="font-mono-code"><?= esc($l['jam_pulang'] ?? '-') ?></td>
                <td><span class="sim-badge <?= sim_badge_class((string) $l['status']) ?>"><?= esc($l['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Input Manual Lupa Kartu -->
<div class="modal fade" id="modalManualScan" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('presensi/scan/process') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="method" value="manual_lupa_kartu">
    <div class="modal-header"><h5 class="modal-title fw-bold">Input Manual (Lupa Kartu)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <label class="form-label">Pilih Siswa</label>
      <select name="code" class="form-select" required>
        <?php foreach (($siswas ?? []) as $s): ?>
          <option value="<?= esc($s['nis']) ?>"><?= esc($s['nis'] . ' — ' . $s['nama'] . ' (' . ($s['nama_rombel'] ?? '-') . ')') ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Catat Presensi</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/html5-qrcode/html5-qrcode.min.js') ?>"></script>
<script>
setInterval(() => {
  const d = new Date();
  document.getElementById('liveClock').textContent = d.toTimeString().slice(0, 8) + ' WITA';
}, 1000);

const form = document.getElementById('scanForm');
const codeInp = document.getElementById('scanCode');
const fb = document.getElementById('scanFeedback');

form.addEventListener('submit', async function (e) {
  e.preventDefault();
  const fd = new FormData(form);
  const res = await fetch(form.action, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
  const data = await res.json();
  const ok = !!data.ok;
  fb.style.background = ok ? '#ecfdf5' : '#fff1f2';
  fb.style.borderColor = ok ? '#10b981' : '#f43f5e';
  fb.textContent = '';
  const msgDiv = document.createElement('div');
  msgDiv.className = 'fw-bold fs-6 ' + (ok ? 'text-success' : 'text-danger');
  msgDiv.textContent = data.message || '';
  const subDiv = document.createElement('div');
  subDiv.className = 'small text-muted mt-1';
  subDiv.textContent = 'Respons server: ' + (data.elapsed_ms || 0) + ' ms • Antrean WA asinkron';
  fb.appendChild(msgDiv);
  fb.appendChild(subDiv);
  Swal.fire({ toast: true, icon: ok ? 'success' : 'warning', title: data.message });
  codeInp.value = '';
  codeInp.focus();
  if (ok && data.siswa) {
    const tr = document.createElement('tr');
    const td1 = document.createElement('td');
    const nm = document.createElement('div'); nm.className = 'fw-semibold'; nm.textContent = data.siswa.nama || '';
    const ns = document.createElement('div'); ns.className = 'font-mono-code text-muted'; ns.textContent = data.siswa.nis || '';
    td1.appendChild(nm); td1.appendChild(ns);
    const td2 = document.createElement('td'); td2.textContent = data.siswa.nama_rombel || '-';
    const td3 = document.createElement('td'); td3.className = 'font-mono-code'; td3.textContent = data.event === 'MASUK' ? (data.jam || '-') : '-';
    const td4 = document.createElement('td'); td4.className = 'font-mono-code'; td4.textContent = data.event === 'PULANG' ? (data.jam || '-') : '-';
    const td5 = document.createElement('td');
    const bd = document.createElement('span'); bd.className = 'sim-badge sim-badge-emerald'; bd.textContent = data.status || '';
    td5.appendChild(bd);
    tr.append(td1, td2, td3, td4, td5);
    document.getElementById('liveScanBody').prepend(tr);
  }
});

let scanner = null;
document.getElementById('btnToggleCam').addEventListener('click', function () {
  const box = document.getElementById('qrReaderBox');
  if (scanner) {
    scanner.stop().finally(() => { scanner = null; box.classList.add('d-none'); });
    return;
  }
  box.classList.remove('d-none');
  scanner = new Html5Qrcode('qrReader');
  scanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: 220 }, (decoded) => {
    document.getElementById('scanMethod').value = 'kamera_hp';
    codeInp.value = decoded;
    form.dispatchEvent(new Event('submit'));
  }).catch(() => {
    Swal.fire({ icon: 'info', title: 'Kamera Tidak Tersedia', text: 'Gunakan scanner USB/Bluetooth atau ketik NIS secara langsung.' });
    box.classList.add('d-none');
    scanner = null;
  });
});
</script>
<?= $this->endSection() ?>
