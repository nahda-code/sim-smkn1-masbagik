<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card" style="max-width:760px">
  <div class="sim-card-header">
    <h2 class="sim-card-title"><i class="bi bi-sliders text-primary"></i> Pengaturan Jam Sekolah &amp; WA Gateway</h2>
  </div>
  <div class="sim-card-body">
    <form action="<?= site_url('presensi/pengaturan') ?>" method="post">
      <?= csrf_field() ?>
      <div class="row g-3 mb-4">
        <div class="col-md-4"><label class="form-label">Jam Masuk Mulai</label><input type="time" name="jam_masuk_mulai" value="<?= esc($cfg['jam_masuk_mulai'] ?? '06:00') ?>" class="form-control font-mono-code"></div>
        <div class="col-md-4"><label class="form-label">Batas Tepat Waktu</label><input type="time" name="jam_masuk_batas" value="<?= esc($cfg['jam_masuk_batas'] ?? '07:15') ?>" class="form-control font-mono-code"></div>
        <div class="col-md-4"><label class="form-label">Jam Pulang Mulai</label><input type="time" name="jam_pulang_mulai" value="<?= esc($cfg['jam_pulang_mulai'] ?? '14:00') ?>" class="form-control font-mono-code"></div>
      </div>

      <h6 class="fw-bold mb-3">Integrasi REST API WA Gateway (Fonnte / Wablas / WAHA)</h6>
      <div class="row g-3 mb-3">
        <div class="col-md-4">
          <label class="form-label">Provider</label>
          <select name="wa_provider" class="form-select">
            <?php foreach (['fonnte' => 'Fonnte', 'wablas' => 'Wablas', 'waha' => 'WAHA Self-Hosted'] as $k => $v): ?>
              <option value="<?= $k ?>" <?= ($cfg['wa_provider'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-8"><label class="form-label">Endpoint URL API</label><input type="url" name="wa_api_url" value="<?= esc($cfg['wa_api_url'] ?? '') ?>" class="form-control font-mono-code" placeholder="https://api.fonnte.com/send"></div>
        <div class="col-md-6"><label class="form-label">API Token / Secret</label><input type="password" name="wa_api_token" value="<?= esc($cfg['wa_api_token'] ?? '') ?>" class="form-control font-mono-code" placeholder="Kosongkan saat mode simulasi"></div>
        <div class="col-md-6"><label class="form-label">Nama Pengirim</label><input type="text" name="wa_sender_name" value="<?= esc($cfg['wa_sender_name'] ?? 'SIM SMKN 1 Masbagik') ?>" class="form-control"></div>
      </div>

      <div class="form-check form-switch mb-4">
        <input class="form-check-input" type="checkbox" name="wa_simulation_mode" value="1" id="waSim" <?= (int) ($cfg['wa_simulation_mode'] ?? 1) === 1 ? 'checked' : '' ?>>
        <label class="form-check-label small fw-semibold" for="waSim">Aktifkan Mode Simulasi Lokal (antrean ditandai terkirim tanpa memanggil API eksternal)</label>
      </div>

      <button type="submit" class="btn-sim btn-sim-primary"><i class="bi bi-check2-circle"></i> Simpan Pengaturan</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
