<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="sim-card">
  <div class="sim-card-header">
    <div>
      <h2 class="sim-card-title"><i class="bi bi-shield-lock text-primary"></i> Akun Single Sign-On (SSO) &amp; Multi-Peran</h2>
      <div class="text-muted small">Akun yang terhubung ke <code>guru_id</code> otomatis mewarisi akses guru, Wali Kelas, dan Guru Wali.</div>
    </div>
    <button type="button" class="btn-sim btn-sim-primary btn-sim-sm" data-sim-create="#modalUser" data-sim-title="Tambah Akun SSO"><i class="bi bi-person-plus"></i> Tambah Akun SSO</button>
  </div>
  <div class="sim-table-wrap">
    <table class="sim-table" data-sim-dt>
      <thead><tr><th>Username</th><th>Nama Lengkap</th><th>Peran Utama</th><th>Peran Tambahan</th><th>Tautan Guru</th><th class="text-end" data-nosort="1">Aksi</th></tr></thead>
      <tbody>
        <?php foreach (($rows ?? []) as $u):
          $ex = $u['extra_roles'] ? json_decode((string) $u['extra_roles'], true) : [];
          $exArr = is_array($ex) ? array_values($ex) : [];
        ?>
          <tr>
            <td class="font-mono-code fw-bold"><?= esc($u['username']) ?></td>
            <td><?= esc($u['nama_lengkap']) ?></td>
            <td><span class="sim-badge sim-badge-indigo"><?= esc(sim_role_label((string) $u['role'])) ?></span></td>
            <td>
              <?php if ($exArr !== []):
                  foreach ($exArr as $er): ?>
                    <span class="sim-badge sim-badge-emerald"><?= esc(sim_role_label((string) $er)) ?></span>
                  <?php endforeach;
              else: ?>
                <span class="text-muted small">—</span>
              <?php endif; ?>
            </td>
            <td><?= esc($u['nama_guru'] ?? 'Non-Guru / Guest') ?></td>
            <td class="text-end">
              <button type="button" class="btn-icon-sm btn-soft-amber" title="Edit Akun SSO"
                data-sim-edit="#modalUser" data-sim-title="Edit Akun SSO"
                data-sim-values="<?= esc(json_encode([
                    'id' => (int) $u['id'], 'username' => $u['username'], 'nama_lengkap' => $u['nama_lengkap'],
                    'role' => $u['role'], 'guru_id' => (string) ($u['guru_id'] ?? ''), 'extra_roles' => $exArr,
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

<div class="modal fade" id="modalUser" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
  <form action="<?= site_url('master/users/store') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="">
    <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Akun SSO</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control font-mono-code" required></div>
      <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Kata Sandi <span class="text-muted fw-normal">(kosongkan saat edit jika tidak diubah)</span></label><input type="password" name="password" class="form-control" minlength="6" data-req-create="1" required></div>
      <div class="row g-2 mb-3">
        <div class="col-6">
          <label class="form-label">Peran Utama</label>
          <select name="role" class="form-select">
            <?php foreach (['admin','piket','guru','kesiswaan','bk','waka_kurikulum','sarpras','perpus','tpmps','kepsek','asesor'] as $r): ?>
              <option value="<?= $r ?>"><?= esc(sim_role_label($r)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-6">
          <label class="form-label">Tautkan Data Guru</label>
          <select name="guru_id" class="form-select">
            <option value="">-- Tidak Ditautkan --</option>
            <?php foreach (($gurus ?? []) as $g): ?><option value="<?= (int) $g['id'] ?>"><?= esc($g['nama']) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div>
        <label class="form-label d-block">Peran Tambahan (Opsional)</label>
        <div class="d-flex flex-wrap gap-2">
          <?php foreach (['tpmps','sarpras','perpus','piket'] as $er): ?>
            <label class="form-check form-check-inline small"><input class="form-check-input" type="checkbox" name="extra_roles[]" value="<?= $er ?>"> <?= esc(sim_role_label($er)) ?></label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn-sim btn-sim-outline" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-sim btn-sim-primary">Simpan Akun</button></div>
  </form>
</div></div></div>
<?= $this->endSection() ?>
