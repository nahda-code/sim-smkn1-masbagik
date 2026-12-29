<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- KPI SIAKAD Adaptif -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="sim-kpi-card">
      <div>
        <div class="sim-kpi-label">Perangkat Ajar Disetujui</div>
        <div class="sim-kpi-value"><?= (int) $prgktPct ?>%</div>
        <div class="sim-kpi-sub">Antrean validasi: <?= (int) $pendPrgkt ?> dokumen</div>
      </div>
      <div class="sim-kpi-icon sim-well-indigo"><i class="bi bi-folder-check"></i></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="sim-kpi-card">
      <div>
        <div class="sim-kpi-label">Jurnal Terisi Hari Ini</div>
        <div class="sim-kpi-value"><?= count($jurnalTodayMap) ?> / <?= count($jadwalToday) ?></div>
        <div class="sim-kpi-sub">Tanggal <?= esc($today) ?></div>
      </div>
      <div class="sim-kpi-icon sim-well-emerald"><i class="bi bi-journal-check"></i></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="sim-kpi-card">
      <div>
        <div class="sim-kpi-label">Alert Jam Kosong</div>
        <div class="sim-kpi-value"><?= max(0, count($jadwalToday) - count($jurnalTodayMap)) ?></div>
        <div class="sim-kpi-sub">Pantauan KBM real-time</div>
      </div>
      <div class="sim-kpi-icon sim-well-rose"><i class="bi bi-exclamation-diamond"></i></div>
    </div>
  </div>
</div>

<!-- Papan Monitoring KBM (Waka Kurikulum & Admin) / Jadwal Mengajar Hari Ini (Guru) -->
<div class="sim-card">
  <div class="sim-card-header">
    <div>
      <h2 class="sim-card-title">
        <i class="bi bi-broadcast-pin text-primary"></i>
        <?= $isWaka ? 'Papan Monitoring KBM Real-Time & Penugasan Inval' : 'Jadwal Mengajar Saya Hari Ini' ?>
      </h2>
      <div class="text-muted small">Hijau: Jurnal Terisi • Kuning: Guru Inval Ditugaskan • Merah: Belum Diisi (Jam Kosong)</div>
    </div>
    <div class="sim-btn-cluster">
      <a href="<?= site_url('siakad/perangkat') ?>" class="btn-sim btn-soft-indigo btn-sim-sm"><i class="bi bi-folder2-open"></i> Perangkat Ajar</a>
      <?php if ($isWaka): ?>
        <a href="<?= site_url('siakad/jadwal') ?>" class="btn-sim btn-soft-emerald btn-sim-sm"><i class="bi bi-calendar3"></i> Jadwal &amp; PKL</a>
        <a href="<?= site_url('siakad/supervisi') ?>" class="btn-sim btn-sim-primary btn-sim-sm"><i class="bi bi-award"></i> Supervisi</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="sim-table-wrap">
    <table class="sim-table">
      <thead><tr><th>Jam Ke</th><th>Kelas &amp; Ruang</th><th>Mata Pelajaran</th><th>Guru Pengampu</th><th>Status KBM</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
        <?php $list = $isWaka ? $jadwalToday : $myJadwal; ?>
        <?php foreach ($list as $j):
          $jid   = (int) $j['id'];
          $hasJr = isset($jurnalTodayMap[$jid]);
          $inv   = $invalTodayMap[$jid] ?? null;
        ?>
          <tr>
            <td class="font-mono-code fw-bold">Jam <?= (int) $j['id_slot_mulai'] ?>–<?= (int) $j['id_slot_selesai'] ?></td>
            <td><div class="fw-semibold"><?= esc($j['nama_rombel']) ?></div><div class="small text-muted"><?= esc($j['ruang_bengkel']) ?></div></td>
            <td class="fw-semibold"><?= esc($j['nama_mapel']) ?></td>
            <td>
              <?= esc($j['nama_guru']) ?>
              <?php if ($inv): ?>
                <div class="small text-warning fw-semibold"><i class="bi bi-arrow-repeat"></i> Inval: <?= esc($inv['nama_pengganti']) ?></div>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($hasJr): ?>
                <span class="sim-badge sim-badge-emerald"><i class="bi bi-check-circle-fill"></i> Terisi</span>
              <?php elseif ($inv): ?>
                <span class="sim-badge sim-badge-amber"><i class="bi bi-person-fill-exclamation"></i> Inval Ditugaskan</span>
              <?php else: ?>
                <span class="sim-badge sim-badge-rose"><i class="bi bi-exclamation-circle-fill"></i> Jam Kosong</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <div class="sim-btn-cluster justify-content-end">
                <a href="<?= site_url('siakad/jurnal?jadwal=' . $jid . '&tanggal=' . $today) ?>" class="btn-sim btn-soft-indigo btn-sim-sm">
                  <i class="bi bi-journal-text"></i> <?= $hasJr ? 'Lihat Jurnal' : 'Isi Jurnal →' ?>
                </a>
                <?php if ($isWaka && ! $hasJr): ?>
                  <button type="button" class="btn-sim btn-soft-amber btn-sim-sm" onclick="openInvalModal(<?= $jid ?>, '<?= esc($j['nama_mapel'] . ' (' . $j['nama_rombel'] . ')', 'js') ?>')">
                    <i class="bi bi-person-plus"></i> Tugaskan Inval
                  </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tugaskan Inval -->
<div class="modal fade" id="modalInval" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('siakad/inval/assign') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id_jadwal" id="invalJadwalId">
    <input type="hidden" name="tanggal" value="<?= esc($today) ?>">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tugaskan Guru Inval + WA</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="p-3 rounded-3 mb-3 small fw-bold" style="background:#fffbeb;color:#b45309" id="invalLabel"></div>
      <div class="mb-3">
        <label class="form-label">Pilih Guru Pengganti (Inval)</label>
        <select name="id_guru_pengganti" class="form-select" required>
          <?php foreach (($gurus ?? []) as $g): ?><option value="<?= (int) $g['id'] ?>"><?= esc($g['nama']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="mb-2"><label class="form-label">Alasan / Catatan</label><input type="text" name="alasan" class="form-control" placeholder="Guru utama dinas luar / izin" required></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Tugaskan &amp; Kirim WA</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openInvalModal(jid, label) {
  document.getElementById('invalJadwalId').value = jid;
  document.getElementById('invalLabel').textContent = label;
  new bootstrap.Modal(document.getElementById('modalInval')).show();
}
</script>
<?= $this->endSection() ?>
