<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-calendar3 text-primary"></i> Jadwal Pelajaran (Validasi Anti-Bentrok)</h2>
        <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalJadwal" data-sim-title="Tambah Jadwal (Anti-Bentrok Guru &amp; Lab)"><i class="bi bi-plus-lg"></i> Tambah Jadwal</button>
      </div>
      <div class="sim-table-wrap">
        <table class="sim-table" data-sim-dt>
          <thead><tr><th>Hari</th><th>Jam</th><th>Rombel</th><th>Mapel &amp; Guru</th><th>Ruang / Bengkel</th><th class="text-end" data-nosort="1">Edit</th></tr></thead>
          <tbody>
            <?php $days = [1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu']; ?>
            <?php foreach (($rows ?? []) as $r): ?>
              <tr>
                <td><span class="sim-badge sim-badge-indigo"><?= $days[(int) $r['hari']] ?? '-' ?></span></td>
                <td class="font-mono-code">Jam <?= (int) $r['id_slot_mulai'] ?>–<?= (int) $r['id_slot_selesai'] ?></td>
                <td class="fw-bold"><?= esc($r['nama_rombel']) ?></td>
                <td><div class="fw-semibold"><?= esc($r['nama_mapel']) ?></div><div class="small text-muted"><?= esc($r['nama_guru']) ?></div></td>
                <td><span class="sim-badge sim-badge-slate"><?= esc($r['ruang_bengkel']) ?></span></td>
                <td class="text-end">
                  <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Jadwal"
                    data-sim-edit="#modalJadwal" data-sim-title="Edit Jadwal (Anti-Bentrok)"
                    data-sim-values="<?= esc(json_encode([
                        'id' => (int) $r['id'], 'hari' => (int) $r['hari'],
                        'id_slot_mulai' => (int) $r['id_slot_mulai'], 'id_slot_selesai' => (int) $r['id_slot_selesai'],
                        'id_rombel' => (int) $r['id_rombel'], 'id_mapel' => (int) $r['id_mapel'],
                        'id_guru' => (int) $r['id_guru'], 'ruang_bengkel' => $r['ruang_bengkel'],
                    ]), 'attr') ?>">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="sim-card h-100">
      <div class="sim-card-header">
        <h2 class="sim-card-title"><i class="bi bi-briefcase text-success"></i> Kalender PKL (Auto-Sync E-Presensi)</h2>
        <button type="button" class="btn-sim btn-soft-emerald btn-sim-sm" data-sim-create="#modalPkl" data-sim-title="Tetapkan Periode PKL (Auto-Sync)"><i class="bi bi-plus-lg"></i> Tambah PKL</button>
      </div>
      <div class="sim-card-body d-flex flex-column gap-2">
        <div class="small text-muted mb-2">Periode PKL otomatis tersinkron ke <code>hari_libur</code> khusus rombel terkait sehingga kelas non-PKL tetap aktif seperti biasa.</div>
        <?php if (empty($pklList)): ?>
          <div class="text-center text-muted small py-4">Belum ada periode PKL terjadwal pada semester ini.</div>
        <?php else: ?>
          <?php foreach ($pklList as $p): ?>
            <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <div class="fw-bold small"><?= esc($p['nama_kegiatan']) ?></div>
                <div class="d-flex align-items-center gap-1">
                  <span class="sim-badge sim-badge-indigo"><?= esc($p['nama_rombel'] ?? 'Semua') ?></span>
                  <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Periode PKL"
                    data-sim-edit="#modalPkl" data-sim-title="Edit Periode PKL"
                    data-sim-values="<?= esc(json_encode([
                        'id' => (int) $p['id'], 'nama_kegiatan' => $p['nama_kegiatan'],
                        'id_rombel' => (string) ($p['id_rombel'] ?? ''),
                        'tanggal_mulai' => $p['tanggal_mulai'], 'tanggal_selesai' => $p['tanggal_selesai'],
                        'lokasi_dudi' => $p['lokasi_dudi'] ?? '',
                    ]), 'attr') ?>">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                </div>
              </div>
              <div class="font-mono-code small text-muted"><?= esc($p['tanggal_mulai']) ?> s.d <?= esc($p['tanggal_selesai']) ?></div>
              <div class="small text-muted"><?= esc($p['lokasi_dudi'] ?? '-') ?></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php if (isset($auth) && $auth->can('siakad.admin', $authUser ?? null)): ?>
<div class="row g-4 mt-1">
  <div class="col-lg-6">
    <div class="sim-card">
      <div class="sim-card-header"><h3 class="sim-card-title"><i class="bi bi-clock text-primary"></i> Kelola Slot Jam Pelajaran (Khusus Admin)</h3></div>
      <div class="sim-card-body">
        <form action="<?= site_url('siakad/slot/store') ?>" method="post" class="row g-2 align-items-end">
          <?= csrf_field() ?>
          <div class="col-2"><label class="form-label">Jam</label><input type="number" name="jam_ke" class="form-control" min="1" max="12" value="1" required></div>
          <div class="col-3"><label class="form-label">Mulai</label><input type="time" name="jam_mulai" class="form-control" value="07:15" required></div>
          <div class="col-3"><label class="form-label">Selesai</label><input type="time" name="jam_selesai" class="form-control" value="08:00" required></div>
          <div class="col-4"><button type="submit" class="btn-sim btn-soft-indigo w-100"><i class="bi bi-save"></i> Simpan Slot</button></div>
        </form>
        <div class="d-flex flex-wrap gap-1 mt-3">
          <?php foreach (($slots ?? []) as $sl): ?>
            <span class="sim-badge sim-badge-slate font-mono-code">J<?= (int) $sl['jam_ke'] ?> <?= esc($sl['jam_mulai']) ?>–<?= esc($sl['jam_selesai']) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="sim-card">
      <div class="sim-card-header"><h3 class="sim-card-title"><i class="bi bi-unlock text-warning"></i> Buka Kunci Jurnal Lewat Tanggal (Khusus Admin)</h3></div>
      <div class="sim-card-body">
        <form action="<?= site_url('siakad/jurnal/unlock') ?>" method="post" class="row g-2 align-items-end">
          <?= csrf_field() ?>
          <div class="col-md-5"><label class="form-label">Jadwal</label><select name="id_jadwal" class="form-select" required><?php foreach (($rows ?? []) as $r): ?><option value="<?= (int) $r['id'] ?>"><?= esc($r['nama_rombel']) ?> — <?= esc($r['nama_mapel']) ?></option><?php endforeach; ?></select></div>
          <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d', strtotime('-1 day')) ?>" required></div>
          <div class="col-md-3"><button type="submit" class="btn-sim btn-soft-amber w-100"><i class="bi bi-unlock"></i> Unlock</button></div>
          <div class="col-12"><input type="text" name="alasan" class="form-control form-control-sm" placeholder="Alasan pembukaan kunci (mis. guru sakit/kendala jaringan)..."></div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Modal Tambah / Edit Jadwal -->
<div class="modal fade" id="modalJadwal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('siakad/jadwal/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Jadwal (Anti-Bentrok Guru &amp; Lab)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-2 mb-3">
        <div class="col-4">
          <label class="form-label">Hari</label>
          <select name="hari" class="form-select"><?php foreach ($days as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-4"><label class="form-label">Jam Mulai</label><input type="number" name="id_slot_mulai" class="form-control" value="1" min="1" max="10"></div>
        <div class="col-4"><label class="form-label">Jam Selesai</label><input type="number" name="id_slot_selesai" class="form-control" value="2" min="1" max="10"></div>
      </div>
      <div class="mb-3"><label class="form-label">Rombel</label><select name="id_rombel" class="form-select"><?php foreach (($rombels ?? []) as $rb): ?><option value="<?= (int) $rb['id'] ?>"><?= esc($rb['nama_rombel']) ?></option><?php endforeach; ?></select></div>
      <div class="mb-3"><label class="form-label">Mata Pelajaran</label><select name="id_mapel" class="form-select"><?php foreach (($mapels ?? []) as $m): ?><option value="<?= (int) $m['id'] ?>"><?= esc($m['nama_mapel']) ?></option><?php endforeach; ?></select></div>
      <div class="mb-3"><label class="form-label">Guru Pengampu</label><select name="id_guru" class="form-select"><?php foreach (($gurus ?? []) as $g): ?><option value="<?= (int) $g['id'] ?>"><?= esc($g['nama']) ?></option><?php endforeach; ?></select></div>
      <div class="mb-2"><label class="form-label">Ruang / Bengkel</label><input type="text" name="ruang_bengkel" class="form-control" placeholder="Lab TKJ 1" required></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan Jadwal</button></div>
  </form>
</div></div></div>

<!-- Modal Tambah / Edit PKL -->
<div class="modal fade" id="modalPkl" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('siakad/pkl/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tetapkan Periode PKL (Auto-Sync)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3"><label class="form-label">Nama Kegiatan PKL</label><input type="text" name="nama_kegiatan" class="form-control" placeholder="PKL Gelombang 1" required></div>
      <div class="mb-3"><label class="form-label">Rombel Peserta PKL</label><select name="id_rombel" class="form-select" required><?php foreach (($rombels ?? []) as $rb): ?><option value="<?= (int) $rb['id'] ?>"><?= esc($rb['nama_rombel']) ?></option><?php endforeach; ?></select></div>
      <div class="row g-2 mb-3">
        <div class="col-6"><label class="form-label">Mulai</label><input type="date" name="tanggal_mulai" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
        <div class="col-6"><label class="form-label">Selesai</label><input type="date" name="tanggal_selesai" class="form-control" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required></div>
      </div>
      <div class="mb-2"><label class="form-label">Lokasi DU/DI</label><input type="text" name="lokasi_dudi" class="form-control" placeholder="PT Telkom / Bengkel Mitra"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-emerald">Simpan &amp; Sinkronkan</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
