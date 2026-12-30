/* ==========================================================================
   SIM SMKN 1 Masbagik Demo — Modules Part B
   Lapor Guru, E-BK & Validasi, Sarpras & Perpus, SIAKAD, Portal SPMI & Asesor
   ========================================================================== */
(function (global) {
  'use strict';

  const { esc, badge } = global.SimModulesA;

  function renderLapor(db) {
    return `
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="sim-card">
            <div class="sim-card-header">
              <div>
                <h2 class="sim-card-title"><i class="bi bi-flag-fill text-danger"></i> Portal Lapor Guru (Mobile-First)</h2>
                <div class="small text-muted">Ringkas di HP — kategori BERAT langsung kirim WA mencantumkan nama pelapor</div>
              </div>
            </div>
            <div class="sim-card-body">
              <div class="mb-3">
                <label class="form-label">1. Pilih Siswa (atau Scan NIS)</label>
                <select id="lpSiswa" class="form-select">
                  ${db.siswas.map((s) => `<option value="${s.id}">${esc(s.nis)} — ${esc(s.nama)} (${esc(s.rombel)})</option>`).join('')}
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">2. Kategori &amp; Jenis Pelanggaran</label>
                <select id="lpMaster" class="form-select" onchange="document.getElementById('lpAlertBerat').classList.toggle('d-none', !this.options[this.selectedIndex].text.includes('BERAT'))">
                  ${db.masterPelanggaran.map((m) => `<option value="${m.id}">[${m.kategori.toUpperCase()} • ${m.poin}] ${esc(m.nama)}</option>`).join('')}
                </select>
              </div>
              <div id="lpAlertBerat" class="d-none p-3 rounded-3 mb-3 small fw-semibold" style="background:#fff1f2;color:#be123c;border:1px solid #fecdd3">
                <i class="bi bi-exclamation-octagon-fill me-1"></i><strong>ALERT BERAT:</strong> WA otomatis (mencantumkan nama pelapor) langsung diantrekan ke Wali Kelas, Guru Wali &amp; Guru BK!
              </div>
              <div class="mb-4">
                <label class="form-label">3. Kronologi Objektif</label>
                <textarea id="lpKrono" rows="3" class="form-control" placeholder="Tuliskan waktu, lokasi, dan kronologi singkat..."></textarea>
              </div>
              ${db.role !== 'asesor'
                ? '<button class="btn-sim btn-sim-rose btn-sim-lg w-100" onclick="SimDemo.submitLapor()"><i class="bi bi-send-fill"></i> Kirim Laporan ke Validasi</button>'
                : '<div class="sim-banner-readonly mb-0"><i class="bi bi-eye"></i><span>Mode Asesor (Read-Only): Pengiriman laporan dinonaktifkan.</span></div>'}
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="sim-card h-100">
            <div class="sim-card-header">
              <h2 class="sim-card-title"><i class="bi bi-clock-history text-primary"></i> Riwayat Pelaporan Masuk</h2>
              <button class="btn-sim btn-soft-amber btn-sim-sm" onclick="SimDemo.go('bk','validasi')">Buka Validasi E-BK →</button>
            </div>
            <div class="sim-table-wrap">
              <table class="sim-table">
                <thead><tr><th>Siswa</th><th>Pelanggaran</th><th>Pelapor</th><th>Status</th><th class="text-end">Edit</th></tr></thead>
                <tbody>
                  ${db.pelanggarans.map((p) => {
                    const s = db.siswas.find((x) => x.id === p.id_siswa) || {};
                    return `<tr><td><div class="fw-semibold">${esc(s.nama)}</div><div class="small text-muted">${esc(s.rombel)}</div></td><td><span class="sim-badge ${badge(p.kategori)}">${esc(p.kategori)} (${p.poin})</span><div class="small mt-1">${esc(p.nama_plg)}</div></td><td class="small">${esc(p.pelapor)}</td><td><span class="sim-badge ${badge(p.status)}">${esc(p.status)}</span></td><td class="text-end">${p.status === 'pending' && db.role !== 'asesor' ? `<button class="btn-icon-sm btn-soft-amber" title="Edit Laporan Pending" onclick="SimDemo.editEntity('pelanggaran',${p.id})"><i class="bi bi-pencil-square"></i></button>` : '<span class="small text-muted">—</span>'}</td></tr>`;
                  }).join('')}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function renderBk(db, subTab) {
    const tab = subTab || (db.role === 'bk' ? 'konseling' : 'validasi');
    const meta = db.rolesMeta[db.role] || db.rolesMeta.admin;
    const ptsOf = (sid) => db.pelanggarans.filter((p) => p.id_siswa === sid && p.status === 'valid').reduce((a, b) => a + b.poin, 0);
    const prOf = (sid) => db.prestasis.filter((p) => p.id_siswa === sid).reduce((a, b) => a + b.poin, 0);
    const isBkPrivate = db.role === 'bk';
    const isScopedWali = db.role === 'wali_kelas' || db.role === 'guru_wali';
    const scopedSiswas = db.role === 'wali_kelas'
      ? db.siswas.filter((s) => s.id_rombel === meta.rombelId)
      : (db.role === 'guru_wali' ? db.siswas.filter((s) => s.id_guru_wali === meta.guruId) : db.siswas);
    const scopedIds = new Set(scopedSiswas.map((s) => s.id));
    const scopedPel = isScopedWali ? db.pelanggarans.filter((p) => scopedIds.has(p.id_siswa)) : db.pelanggarans;

    return `
      <div class="sim-role-header">
        <div>
          <span class="sim-badge ${esc(meta.badge)} mb-1">${esc(meta.label)}</span>
          <h2>${isBkPrivate ? 'Dashboard Ruang Privat Guru BK' : (isScopedWali ? 'Dashboard Pembinaan & Validasi Kelas Dampingan' : 'Dashboard Bimbingan Konseling & Kesiswaan')}</h2>
          <p>${isBkPrivate ? 'Akses penuh catatan konseling psikologis privat, validasi laporan, ambang poin 25/50/75+, dan surat panggilan.' : (isScopedWali ? 'Menampilkan siswa pada lingkup kelas/dampingan Anda; catatan psikologis BK tetap terlindungi.' : 'Pantauan validasi pelanggaran beraudit SPMI, ambang pembinaan siswa, dan galeri prestasi sekolah.')}</p>
        </div>
        <button class="btn-sim btn-soft-rose btn-sim-sm" onclick="SimDemo.openApp('lapor')"><i class="bi bi-flag"></i> + Laporan Baru</button>
      </div>

      <div class="sim-card mb-3">
        <div class="sim-card-body py-3 sim-toolbar">
          <div class="sim-segmented">
            <button class="sim-seg-btn ${tab==='validasi'?'active':''}" onclick="SimDemo.go('bk','validasi')"><i class="bi bi-patch-check"></i> Validasi (${scopedPel.filter(p=>p.status==='pending').length})</button>
            <button class="sim-seg-btn ${tab==='ambang'?'active':''}" onclick="SimDemo.go('bk','ambang')"><i class="bi bi-heart-pulse"></i> Ambang Poin &amp; Surat PDF</button>
            <button class="sim-seg-btn ${tab==='konseling'?'active':''}" onclick="SimDemo.go('bk','konseling')"><i class="bi bi-lock"></i> Konseling Privat BK</button>
            <button class="sim-seg-btn ${tab==='prestasi'?'active':''}" onclick="SimDemo.go('bk','prestasi')"><i class="bi bi-trophy"></i> Prestasi (${db.prestasis.length})</button>
          </div>
        </div>
      </div>

      ${tab === 'validasi' ? `
        <div class="sim-card">
          <div class="sim-card-header"><h2 class="sim-card-title">Validasi Berjenjang Laporan (Catatan Wajib Audit SPMI)</h2></div>
          <div class="sim-table-wrap">
            <table class="sim-table">
              <thead><tr><th>Siswa</th><th>Pelanggaran &amp; Kronologi</th><th>Pelapor</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
              <tbody>
                ${scopedPel.map((p) => {
                  const s = db.siswas.find((x) => x.id === p.id_siswa) || {};
                  return `<tr>
                    <td><div class="fw-semibold">${esc(s.nama)}</div><div class="small text-muted">${esc(s.rombel)}</div></td>
                    <td><span class="sim-badge ${badge(p.kategori)}">${esc(p.kategori)} • ${p.poin} Poin</span><div class="fw-semibold small mt-1">${esc(p.nama_plg)}</div><div class="small text-muted">${esc(p.kronologi)}</div></td>
                    <td class="small">${esc(p.pelapor)}</td>
                    <td><span class="sim-badge ${badge(p.status)}">${esc(p.status)}</span></td>
                    <td class="text-end">
                      ${p.status === 'pending' && db.role !== 'asesor' ? `
                        <div class="sim-btn-cluster justify-content-end">
                          <button class="btn-icon-sm btn-soft-amber" title="Edit Laporan" onclick="SimDemo.editEntity('pelanggaran',${p.id})"><i class="bi bi-pencil-square"></i></button>
                          <button class="btn-sim btn-soft-emerald btn-sim-sm" onclick="SimDemo.validatePelanggaran(${p.id},'valid')"><i class="bi bi-check-lg"></i> Setujui</button>
                          <button class="btn-sim btn-soft-rose btn-sim-sm" onclick="SimDemo.validatePelanggaran(${p.id},'ditolak')"><i class="bi bi-x-lg"></i> Tolak</button>
                        </div>
                      ` : `<span class="small text-muted">${esc(p.catatan_audit || '—')}</span>`}
                    </td>
                  </tr>`;
                }).join('')}
              </tbody>
            </table>
          </div>
        </div>
      ` : tab === 'ambang' ? `
        <div class="row g-3 mb-3">
          <div class="col-md-4"><div class="sim-kpi-card"><div><div class="sim-kpi-label">Ambang 1</div><div class="sim-kpi-value">25+ Poin</div><div class="sim-kpi-sub">WA otomatis WK &amp; Guru Wali</div></div><div class="sim-kpi-icon sim-well-amber"><i class="bi bi-bell"></i></div></div></div>
          <div class="col-md-4"><div class="sim-kpi-card"><div><div class="sim-kpi-label">Ambang 2</div><div class="sim-kpi-value">50+ Poin</div><div class="sim-kpi-sub">Wajib Konseling Psikologis BK</div></div><div class="sim-kpi-icon sim-well-indigo"><i class="bi bi-chat-heart"></i></div></div></div>
          <div class="col-md-4"><div class="sim-kpi-card"><div><div class="sim-kpi-label">Ambang 3</div><div class="sim-kpi-value">75+ Poin</div><div class="sim-kpi-sub">Terbitkan Surat Panggilan PDF + WA</div></div><div class="sim-kpi-icon sim-well-rose"><i class="bi bi-file-earmark-pdf"></i></div></div></div>
        </div>
        <div class="sim-card">
          <div class="sim-card-header"><h2 class="sim-card-title">Akumulasi Poin Valid &amp; Generator Surat Panggilan PDF</h2></div>
          <div class="sim-table-wrap">
            <table class="sim-table">
              <thead><tr><th>Siswa</th><th>Poin Valid</th><th>Prestasi (Terpisah)</th><th class="text-end">Aksi BK</th></tr></thead>
              <tbody>
                ${scopedSiswas.map((s) => {
                  const pt = ptsOf(s.id);
                  const pr = prOf(s.id);
                  return `<tr>
                    <td><div class="fw-semibold">${esc(s.nama)}</div><div class="small text-muted">${esc(s.rombel)}</div></td>
                    <td><span class="sim-badge ${pt>=75?'sim-badge-rose':(pt>=25?'sim-badge-amber':'sim-badge-emerald')}">${pt} Poin${pt>=75?' (!!)':''}</span></td>
                    <td><span class="sim-badge sim-badge-indigo">+${pr} Apresiasi</span></td>
                    <td class="text-end">${pt>=25 && db.role !== 'asesor' ? `<button class="btn-sim btn-soft-rose btn-sim-sm" onclick="SimDemo.openSuratPreview(${s.id},${pt})"><i class="bi bi-file-earmark-pdf"></i> Buat Surat PDF → WA</button>` : '<span class="small text-muted">Kondusif</span>'}</td>
                  </tr>`;
                }).join('')}
              </tbody>
            </table>
          </div>
        </div>
      ` : tab === 'konseling' ? (
        db.role !== 'bk' ? `
          <div class="sim-card p-5 text-center">
            <div class="sim-well-rose mx-auto mb-3" style="width:56px;height:56px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.6rem"><i class="bi bi-shield-lock-fill"></i></div>
            <h3 class="fw-bold fs-5">403 — Catatan Konseling Psikologis Privat (Khusus Guru BK)</h3>
            <p class="text-muted small mx-auto" style="max-width:460px">Sesuai batasan privasi PRD Bab 7, peran <strong>${esc(meta.label)}</strong> tidak diizinkan membuka catatan konseling psikologis siswa. Ganti peran ke <strong>Guru BK</strong> untuk membuka ruang privat ini.</p>
            <button class="btn-sim btn-soft-rose btn-sim-sm" onclick="SimDemo.switchRole('bk')"><i class="bi bi-arrow-repeat"></i> Beralih ke Peran Guru BK</button>
          </div>
        ` : `
          <div class="sim-card">
            <div class="sim-card-header">
              <h2 class="sim-card-title"><i class="bi bi-lock-fill text-danger"></i> Ruang Catatan Konseling Privat BK</h2>
              <button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.createEntity('konseling')"><i class="bi bi-plus-lg"></i> Catat Sesi Konseling</button>
            </div>
            <div class="sim-table-wrap">
              <table class="sim-table">
                <thead><tr><th>Tanggal</th><th>Siswa</th><th>Topik</th><th>Catatan Psikologis Privat</th><th>Tindak Lanjut</th><th class="text-end">Edit</th></tr></thead>
                <tbody>
                  ${db.konselings.map((k) => {
                    const s = db.siswas.find((x) => x.id === k.id_siswa) || {};
                    return `<tr><td class="font-mono-code">${esc(k.tanggal)}</td><td class="fw-semibold">${esc(s.nama)}</td><td class="fw-semibold">${esc(k.topik)}</td><td>${esc(k.catatan_privat)}</td><td>${esc(k.tindak_lanjut)}</td><td class="text-end"><button class="btn-icon-sm btn-soft-amber" title="Edit Sesi Konseling" onclick="SimDemo.editEntity('konseling',${k.id})"><i class="bi bi-pencil-square"></i></button></td></tr>`;
                  }).join('')}
                </tbody>
              </table>
            </div>
          </div>
        `
      ) : `
        <div class="sim-card">
          <div class="sim-card-header">
            <h2 class="sim-card-title"><i class="bi bi-trophy-fill text-warning"></i> Galeri Prestasi &amp; Piagam (Komponen 4 SPMI)</h2>
            ${db.role !== 'asesor' ? '<button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.createEntity(\'prestasi\')"><i class="bi bi-plus-lg"></i> Tambah Prestasi</button>' : ''}
          </div>
          <div class="sim-table-wrap">
            <table class="sim-table">
              <thead><tr><th>Siswa</th><th>Nama Prestasi</th><th>Tingkat</th><th>Peringkat</th><th>Poin</th><th class="text-end">Edit</th></tr></thead>
              <tbody>
                ${db.prestasis.map((pr) => {
                  const s = db.siswas.find((x) => x.id === pr.id_siswa) || {};
                  return `<tr><td><div class="fw-semibold">${esc(s.nama)}</div><div class="small text-muted">${esc(s.rombel)}</div></td><td class="fw-semibold">${esc(pr.nama)}</td><td>${esc(pr.tingkat)}</td><td><span class="sim-badge sim-badge-indigo">${esc(pr.peringkat)}</span></td><td><span class="sim-badge sim-badge-emerald">+${pr.poin}</span></td><td class="text-end">${db.role !== 'asesor' ? `<button class="btn-icon-sm btn-soft-amber" title="Edit Prestasi" onclick="SimDemo.editEntity('prestasi',${pr.id})"><i class="bi bi-pencil-square"></i></button>` : '—'}</td></tr>`;
                }).join('')}
              </tbody>
            </table>
          </div>
        </div>
      `}
    `;
  }

  function renderSarpras(db, mode) {
    const isPerpus = mode === 'perpus';
    const meta = db.rolesMeta[db.role] || db.rolesMeta.admin;
    const items = db.asets.filter((a) => isPerpus ? a.jenis === 'perpus' : a.jenis === 'sarpras');
    const trxs = db.sirkulasis.filter((s) => isPerpus ? s.jenis === 'perpus' : s.jenis === 'sarpras');
    return `
      <div class="sim-role-header">
        <div>
          <span class="sim-badge ${esc(meta.badge)} mb-1">${esc(meta.label)}</span>
          <h2>${isPerpus ? 'Dashboard Perpustakaan Sekolah' : 'Dashboard Sarpras Bengkel & Alat Praktik'}</h2>
          <p>${isPerpus ? 'Kelola sirkulasi peminjaman buku double-scan, katalog pustaka, dan stiker barcode buku.' : 'Kelola peminjaman alat praktik bengkel jurusan, verifikasi kondisi kembali, dan tiket pemeliharaan.'}</p>
        </div>
        <div class="sim-btn-cluster">
          ${db.role !== 'asesor' ? `<button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.createEntity('${isPerpus ? 'aset_perpus' : 'aset_sarpras'}')"><i class="bi bi-plus-lg"></i> Tambah ${isPerpus ? 'Buku' : 'Aset'}</button>` : ''}
          <button class="btn-sim btn-soft-indigo btn-sim-sm" onclick="SimDemo.previewStickers('${isPerpus?'perpus':'sarpras'}')"><i class="bi bi-upc"></i> Cetak Stiker Barcode</button>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-5">
          <div class="sim-card h-100">
            <div class="sim-card-header"><h2 class="sim-card-title"><i class="bi bi-upc-scan text-primary"></i> Sirkulasi Double-Scan (${isPerpus ? 'Perpustakaan' : 'Bengkel &amp; Sarpras'})</h2></div>
            <div class="sim-card-body">
              <div class="mb-3"><label class="form-label">1. Scan Kartu Warga (NIS)</label><input id="srpCitizen" class="form-control font-mono-code" value="2026001"></div>
              <div class="mb-3"><label class="form-label">2. Scan Barcode ${isPerpus ? 'Buku' : 'Aset'} (pisahkan koma)</label><input id="srpItems" class="form-control font-mono-code" value="${isPerpus ? 'BUKU-0488' : 'INV-TKJ-014, INV-TKR-008'}"></div>
              ${db.role !== 'asesor' ? `<button class="btn-sim btn-sim-primary btn-sim-lg w-100 mb-3" onclick="SimDemo.borrowAset('${isPerpus?'perpus':'sarpras'}')"><i class="bi bi-box-arrow-up-right"></i> Simpan Peminjaman Double-Scan</button>` : '<div class="sim-banner-readonly mb-3"><i class="bi bi-eye"></i><span>Mode Asesor (Read-Only)</span></div>'}
              <div class="small text-muted">Klik tombol "+" pada tabel di kanan untuk menambah kode barcode cepat.</div>
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="sim-card h-100">
            <div class="sim-card-header">
              <h2 class="sim-card-title"><i class="bi ${isPerpus?'bi-book text-success':'bi-tools text-warning'}"></i> Master ${isPerpus?'Katalog Buku':'Aset Bengkel'}</h2>
              <span class="sim-badge sim-badge-slate">${items.length} item terdaftar</span>
            </div>
            <div class="sim-table-wrap">
              <table class="sim-table">
                <thead><tr><th>Barcode</th><th>Nama Item</th><th>Unit</th><th>Stok</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                  ${items.map((a) => `<tr><td><span class="sim-badge sim-badge-indigo font-mono-code">${esc(a.kode)}</span></td><td class="fw-semibold">${esc(a.nama)}</td><td class="small">${esc(a.unit)}</td><td><span class="sim-badge ${a.stok_tersedia>0?'sim-badge-emerald':'sim-badge-rose'}">${a.stok_tersedia}/${a.stok_total}</span></td><td class="text-end"><div class="btn-icon-group">${db.role !== 'asesor' ? `<button class="btn-icon-sm btn-soft-amber" title="Edit Aset / Buku" onclick="SimDemo.editEntity('aset',${a.id})"><i class="bi bi-pencil-square"></i></button>` : ''}<button class="btn-icon-sm btn-soft-emerald" title="Masukkan ke scan" onclick="SimDemo.appendScanCode('${a.kode}')"><i class="bi bi-plus-lg"></i></button></div></td></tr>`).join('')}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="sim-card">
        <div class="sim-card-header">
          <h3 class="sim-card-title"><i class="bi bi-arrow-left-right text-primary"></i> Transaksi Peminjaman &amp; Cek Kondisi Pengembalian</h3>
          <span class="sim-badge sim-badge-amber">Tiket Maintenance: ${db.maintenances.length}</span>
        </div>
        <div class="sim-table-wrap">
          <table class="sim-table">
            <thead><tr><th>Kode</th><th>Peminjam</th><th>Item</th><th>Status</th><th class="text-end">Pengembalian</th></tr></thead>
            <tbody>
              ${trxs.map((t) => `<tr>
                <td class="font-mono-code small fw-bold">${esc(t.kode_trx)}</td>
                <td class="fw-semibold">${esc(t.peminjam)}</td>
                <td>${t.items.map((i) => `<div class="small"><span class="font-mono-code">${esc(i.kode)}</span> ${esc(i.nama)} ${i.kondisi?`<span class="sim-badge ${badge(i.kondisi)}">${esc(i.kondisi)}</span>`:''}</div>`).join('')}</td>
                <td><span class="sim-badge ${badge(t.status)}">${esc(t.status)}</span></td>
                <td class="text-end">
                  ${t.status !== 'selesai' && db.role !== 'asesor' ? `
                    <div class="sim-btn-cluster justify-content-end">
                      <button class="btn-sim btn-soft-emerald btn-sim-sm" onclick="SimDemo.returnAset(${t.id},'Baik')"><i class="bi bi-check-lg"></i> Kembali Baik</button>
                      <button class="btn-sim btn-soft-amber btn-sim-sm" onclick="SimDemo.returnAset(${t.id},'Rusak Ringan')"><i class="bi bi-wrench"></i> Rusak → Maint</button>
                    </div>
                  ` : '<span class="small text-muted">Selesai</span>'}
                </td>
              </tr>`).join('')}
            </tbody>
          </table>
        </div>
      </div>
    `;
  }

  function renderSiakad(db, subTab) {
    const meta = db.rolesMeta[db.role] || db.rolesMeta.admin;
    const isWaka = ['admin', 'waka_kurikulum', 'kepsek'].includes(db.role);
    const allowedTabs = isWaka ? ['monitoring', 'jurnal', 'perangkat', 'jadwal', 'supervisi'] : ['monitoring', 'jurnal', 'perangkat'];
    const tab = allowedTabs.includes(subTab) ? subTab : 'monitoring';

    const myGuruName = meta.guruName || meta.name;
    const visibleJadwals = isWaka ? db.jadwals : db.jadwals.filter((j) => j.guru === myGuruName);
    const visibleJurnals = isWaka ? db.jurnals : db.jurnals.filter((jr) => jr.guru === myGuruName);
    const visiblePerangkats = isWaka ? db.perangkats : db.perangkats.filter((p) => p.guru === myGuruName);

    const terisiCount = visibleJadwals.filter((j) => db.jurnals.some((jr) => jr.id_jadwal === j.id)).length;
    const kosongCount = Math.max(0, visibleJadwals.length - terisiCount);
    const pendPerangkat = visiblePerangkats.filter((p) => p.status === 'pending').length;

    return `
      <div class="sim-role-header">
        <div>
          <span class="sim-badge ${esc(meta.badge)} mb-1">${esc(meta.label)}</span>
          <h2>${isWaka ? 'Dashboard Waka Kurikulum — Monitoring KBM &amp; Supervisi' : 'Dashboard Mengajar Guru — ' + esc(myGuruName)}</h2>
          <p>${isWaka
            ? 'Pantau keterlaksanaan KBM seluruh kelas secara real-time, tugaskan guru inval, kelola jadwal anti-bentrok, validasi perangkat ajar, dan rubrik supervisi.'
            : 'Menampilkan khusus jadwal mengajar Anda hari ini, pengisian jurnal KBM terhubung scan gerbang, dan status perangkat ajar pribadi.'}</p>
        </div>
        <div class="sim-btn-cluster">
          <button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.go('siakad','jurnal')"><i class="bi bi-journal-plus"></i> Isi Jurnal Mengajar</button>
          ${isWaka ? '<button class="btn-sim btn-soft-indigo btn-sim-sm" onclick="SimDemo.go(\'siakad\',\'jadwal\')"><i class="bi bi-calendar3"></i> Jadwal &amp; PKL</button>' : ''}
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">${isWaka ? 'Jadwal Hari Ini' : 'Jadwal Mengajar Saya'}</div><div class="sim-kpi-value">${visibleJadwals.length}</div><div class="sim-kpi-sub">${isWaka ? 'Seluruh rombel aktif' : 'Sesi kelas Anda'}</div></div><div class="sim-kpi-icon sim-well-indigo"><i class="bi bi-calendar2-check"></i></div></div></div>
        <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">${isWaka ? 'KBM Terisi Jurnal' : 'Jurnal Saya Terisi'}</div><div class="sim-kpi-value">${terisiCount}</div><div class="sim-kpi-sub">Terhubung scan gerbang</div></div><div class="sim-kpi-icon sim-well-emerald"><i class="bi bi-journal-check"></i></div></div></div>
        <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">${isWaka ? 'Jam Kosong / Belum Isi' : 'Belum Isi Jurnal'}</div><div class="sim-kpi-value">${kosongCount}</div><div class="sim-kpi-sub">${isWaka ? 'Siap penugasan inval' : 'Segera lengkapi jurnal'}</div></div><div class="sim-kpi-icon sim-well-rose"><i class="bi bi-exclamation-circle"></i></div></div></div>
        <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">${isWaka ? 'Perangkat Pending' : 'Perangkat Ajar Saya'}</div><div class="sim-kpi-value">${isWaka ? pendPerangkat : visiblePerangkats.length}</div><div class="sim-kpi-sub">${isWaka ? 'Menunggu validasi Waka' : 'Modul / ATP / CP'}</div></div><div class="sim-kpi-icon sim-well-amber"><i class="bi bi-folder2-open"></i></div></div></div>
      </div>

      <div class="sim-card mb-3">
        <div class="sim-card-body py-3 sim-toolbar">
          <div class="sim-segmented">
            <button class="sim-seg-btn ${tab==='monitoring'?'active':''}" onclick="SimDemo.go('siakad','monitoring')"><i class="bi bi-broadcast-pin"></i> ${isWaka ? 'Monitoring KBM & Inval' : 'Jadwal Mengajar Saya'}</button>
            <button class="sim-seg-btn ${tab==='jurnal'?'active':''}" onclick="SimDemo.go('siakad','jurnal')"><i class="bi bi-journal-text"></i> ${isWaka ? 'Jurnal & Bolos Jam' : 'Jurnal Mengajar Saya'}</button>
            <button class="sim-seg-btn ${tab==='perangkat'?'active':''}" onclick="SimDemo.go('siakad','perangkat')"><i class="bi bi-folder2-open"></i> ${isWaka ? 'Validasi Perangkat Ajar' : 'Perangkat Ajar Saya'}</button>
            ${isWaka ? `<button class="sim-seg-btn ${tab==='jadwal'?'active':''}" onclick="SimDemo.go('siakad','jadwal')"><i class="bi bi-calendar3"></i> Jadwal Anti-Bentrok &amp; PKL</button>` : ''}
            ${isWaka ? `<button class="sim-seg-btn ${tab==='supervisi'?'active':''}" onclick="SimDemo.go('siakad','supervisi')"><i class="bi bi-award"></i> Supervisi Akademik</button>` : ''}
          </div>
        </div>
      </div>

      ${tab === 'monitoring' ? `
        <div class="sim-card">
          <div class="sim-card-header"><h2 class="sim-card-title">${isWaka ? 'Papan Monitoring KBM Real-Time (Hijau Terisi • Kuning Inval • Merah Jam Kosong)' : 'Jadwal Mengajar Hari Ini — ' + esc(myGuruName)}</h2></div>
          <div class="sim-table-wrap">
            <table class="sim-table">
              <thead><tr><th>Jam</th><th>Kelas &amp; Lab</th><th>Mapel &amp; Guru</th><th>Status KBM</th><th class="text-end">Aksi</th></tr></thead>
              <tbody>
                ${visibleJadwals.map((j) => {
                  const hasJ = db.jurnals.some((jr) => jr.id_jadwal === j.id);
                  return `<tr>
                    <td class="font-mono-code fw-bold">Jam ${j.jam_mulai}–${j.jam_selesai}</td>
                    <td><div class="fw-semibold">${esc(j.rombel)}</div><div class="small text-muted">${esc(j.ruang)}</div></td>
                    <td><div class="fw-semibold">${esc(j.mapel)}</div><div class="small text-muted">${esc(j.guru)}${j.inval?` • <span class="text-warning fw-bold">Inval: ${esc(j.inval)}</span>`:''}</div></td>
                    <td>${hasJ?'<span class="sim-badge sim-badge-emerald">Terisi</span>':(j.inval?'<span class="sim-badge sim-badge-amber">Inval Ditugaskan</span>':'<span class="sim-badge sim-badge-rose">Belum Isi Jurnal</span>')}</td>
                    <td class="text-end">
                      <div class="sim-btn-cluster justify-content-end">
                        ${isWaka && db.role !== 'asesor' ? `<button class="btn-icon-sm btn-soft-amber" title="Edit Jadwal" onclick="SimDemo.editEntity('jadwal',${j.id})"><i class="bi bi-pencil-square"></i></button>` : ''}
                        <button class="btn-sim btn-soft-indigo btn-sim-sm" onclick="SimDemo.go('siakad','jurnal')">Isi Jurnal →</button>
                        ${isWaka && !hasJ && db.role !== 'asesor' ? `<button class="btn-sim btn-soft-amber btn-sim-sm" onclick="SimDemo.assignInval(${j.id})"><i class="bi bi-person-plus"></i> Tugaskan Inval</button>` : ''}
                      </div>
                    </td>
                  </tr>`;
                }).join('')}
              </tbody>
            </table>
          </div>
        </div>
      ` : tab === 'jurnal' ? `
        <div class="row g-4">
          <div class="col-lg-7">
            <div class="sim-card">
              <div class="sim-card-header"><h2 class="sim-card-title">Isi Jurnal Mengajar (Tarik Otomatis Absen Gerbang + Deteksi Bolos Jam)</h2></div>
              <div class="sim-card-body">
                <div class="row g-3 mb-3">
                  <div class="col-md-5"><label class="form-label">Jadwal Kelas</label><select id="jrJadwal" class="form-select">${visibleJadwals.map(j=>`<option value="${j.id}">${esc(j.rombel)} — ${esc(j.mapel)}</option>`).join('')}</select></div>
                  <div class="col-md-7"><label class="form-label">Materi ATP / Praktikum</label><input id="jrMateri" class="form-control" value="Implementasi Routing & Keamanan Jaringan SMK"></div>
                </div>
                <div class="p-3 rounded-3 mb-3" style="background:#f8fafc;border:1px solid #e1e6ef">
                  <div class="fw-bold small mb-2 text-primary"><i class="bi bi-qr-code-scan me-1"></i>Tarik Otomatis dari Scan Gerbang Hari Ini:</div>
                  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 py-2 border-bottom">
                    <div><strong>Baiq Aulia Rahma</strong> <span class="sim-badge sim-badge-emerald">Gerbang 07:04</span></div>
                    <span class="sim-badge sim-badge-emerald">Hadir di Kelas</span>
                  </div>
                  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2">
                    <div><strong>Lalu Rizky Pratama</strong> <span class="sim-badge sim-badge-amber">Gerbang 07:19</span></div>
                    <label class="form-check small fw-bold text-danger m-0"><input type="checkbox" id="jrBolosChk" class="form-check-input" checked> Tandai Bolos Jam &amp; Kirim ke Antrean E-BK</label>
                  </div>
                </div>
                ${db.role !== 'asesor' ? '<button class="btn-sim btn-sim-primary" onclick="SimDemo.submitJurnal()"><i class="bi bi-check2-circle"></i> Simpan Jurnal Mengajar</button>' : '<div class="sim-banner-readonly mb-0"><i class="bi bi-eye"></i><span>Mode Asesor (Read-Only)</span></div>'}
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="sim-card h-100">
              <div class="sim-card-header"><h3 class="sim-card-title">${isWaka ? 'Riwayat Jurnal Mengajar Sekolah' : 'Riwayat Jurnal Mengajar Saya'}</h3></div>
              <div class="sim-card-body d-flex flex-column gap-2">
                ${visibleJurnals.length ? visibleJurnals.map((jr) => `
                  <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e1e6ef">
                    <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                      <span class="fw-bold small">${esc(jr.rombel)} — ${esc(jr.mapel)}</span>
                      ${db.role !== 'asesor' ? `<button class="btn-icon-sm btn-soft-amber" title="Edit Materi Jurnal" onclick="SimDemo.editEntity('jurnal',${jr.id})"><i class="bi bi-pencil-square"></i></button>` : ''}
                    </div>
                    <div class="small">${esc(jr.materi)}</div>
                    <div class="small text-muted mt-1">${esc(jr.guru)} • <span class="font-mono-code">${esc(jr.tanggal)}</span></div>
                  </div>
                `).join('') : '<div class="text-muted small py-3 text-center">Belum ada jurnal mengajar tercatat hari ini. Silakan isi melalui formulir di samping.</div>'}
              </div>
            </div>
          </div>
        </div>
      ` : tab === 'perangkat' ? `
        <div class="sim-card">
          <div class="sim-card-header">
            <h2 class="sim-card-title">${isWaka ? 'Validasi Perangkat Ajar Waka Kurikulum' : 'Daftar Perangkat Ajar Saya'}</h2>
            ${db.role !== 'asesor' ? '<button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.createEntity(\'perangkat\')"><i class="bi bi-upload"></i> Unggah Perangkat Ajar</button>' : ''}
          </div>
          <div class="sim-table-wrap">
            <table class="sim-table">
              <thead><tr><th>Guru</th><th>Jenis</th><th>Judul</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
              <tbody>
                ${visiblePerangkats.map((p) => `<tr><td class="fw-semibold">${esc(p.guru)}</td><td><span class="sim-badge sim-badge-indigo">${esc(p.jenis)}</span></td><td>${esc(p.judul)}</td><td><span class="sim-badge ${badge(p.status)}">${esc(p.status)}</span></td><td class="text-end">${db.role !== 'asesor' ? `<div class="sim-btn-cluster justify-content-end"><button class="btn-icon-sm btn-soft-amber" title="Edit Perangkat Ajar" onclick="SimDemo.editEntity('perangkat',${p.id})"><i class="bi bi-pencil-square"></i></button>${isWaka ? `<button class="btn-sim btn-soft-emerald btn-sim-sm" onclick="SimDemo.validatePerangkat(${p.id},'disetujui')">Setujui</button><button class="btn-sim btn-soft-amber btn-sim-sm" onclick="SimDemo.validatePerangkat(${p.id},'revisi')"><i class="bi bi-whatsapp"></i> Revisi + WA</button>` : ''}</div>` : '—'}</td></tr>`).join('')}
              </tbody>
            </table>
          </div>
        </div>
      ` : tab === 'jadwal' ? `
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="sim-card">
              <div class="sim-card-header"><h2 class="sim-card-title">Uji Validasi Jadwal Anti-Bentrok</h2></div>
              <div class="sim-card-body">
                <p class="small text-muted">Coba tambahkan jadwal di <strong>Senin Jam 1–4 Lab TKJ 1</strong> untuk melihat penolakan bentrok otomatis!</p>
                <div class="row g-2 mb-3">
                  <div class="col-4"><label class="form-label">Jam Mulai</label><input id="jdStart" type="number" class="form-control" value="2"></div>
                  <div class="col-4"><label class="form-label">Jam Selesai</label><input id="jdEnd" type="number" class="form-control" value="3"></div>
                  <div class="col-4"><label class="form-label">Ruang/Lab</label><input id="jdRuang" class="form-control" value="Lab TKJ 1"></div>
                </div>
                ${db.role !== 'asesor' ? '<button class="btn-sim btn-sim-primary w-100" onclick="SimDemo.testAddJadwal()"><i class="bi bi-shield-check"></i> Simpan &amp; Cek Anti-Bentrok</button>' : ''}
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="sim-card">
              <div class="sim-card-header"><h2 class="sim-card-title">Kalender PKL (Scoped per Rombel)</h2></div>
              <div class="sim-card-body">
                <p class="small text-muted">Menandai <strong>XI TKJ 1</strong> PKL otomatis menyinkronkan status PKL pada E-Presensi tanpa mengganggu kelas XI RPL 1.</p>
                ${db.role !== 'asesor' ? '<button class="btn-sim btn-soft-emerald w-100" onclick="SimDemo.togglePklTkj()"><i class="bi bi-briefcase"></i> Toggle Periode PKL Kelas XI TKJ 1</button>' : ''}
              </div>
            </div>
          </div>
        </div>
      ` : `
        <div class="sim-card">
          <div class="sim-card-header">
            <h2 class="sim-card-title">Supervisi Akademik Berbasis Rubrik Digital</h2>
            ${isWaka && db.role !== 'asesor' ? '<button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.createEntity(\'supervisi\')"><i class="bi bi-plus-lg"></i> Catat Supervisi</button>' : ''}
          </div>
          <div class="sim-table-wrap">
            <table class="sim-table">
              <thead><tr><th>Tanggal</th><th>Guru</th><th>Mapel &amp; Kelas</th><th>Skor Akhir</th><th>Predikat</th><th>Rekomendasi</th><th class="text-end">Edit</th></tr></thead>
              <tbody>
                ${db.supervisis.map((sp) => `<tr><td class="font-mono-code">${esc(sp.tanggal)}</td><td class="fw-semibold">${esc(sp.guru)}</td><td>${esc(sp.mapel)} (${esc(sp.rombel)})</td><td class="font-mono-code fw-bold">${sp.skor}</td><td><span class="sim-badge sim-badge-emerald">${esc(sp.predikat)}</span></td><td class="small">${esc(sp.rekomendasi)}</td><td class="text-end">${db.role !== 'asesor' ? `<button class="btn-icon-sm btn-soft-amber" title="Edit Supervisi" onclick="SimDemo.editEntity('supervisi',${sp.id})"><i class="bi bi-pencil-square"></i></button>` : '—'}</td></tr>`).join('')}
              </tbody>
            </table>
          </div>
        </div>
      `}
    `;
  }

  function renderSpmi(db, isAsesorView) {
    const m = SimStore.computeSpmi();
    const readOnly = isAsesorView || db.role === 'asesor';
    return `
      ${readOnly ? `<div class="sim-banner-readonly"><i class="bi bi-shield-check fs-5"></i><span><strong>Mode Visitasi Asesor BAN-PDM (100% Read-Only):</strong> Seluruh tombol ubah/hapus disembunyikan; klik "Live →" untuk uji petik transaksi riil.</span></div>` : ''}
      <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">K3 • Disiplin Gerbang</div><div class="sim-kpi-value">${m.disiplin}%</div><div class="sim-kpi-sub">Live Query E-Presensi</div></div><div class="sim-kpi-icon sim-well-emerald"><i class="bi bi-shield-check"></i></div></div></div>
        <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">K3 • Kasus BK Tertangani</div><div class="sim-kpi-value">${m.bkPct}%</div><div class="sim-kpi-sub">Live Query Validasi &amp; BK</div></div><div class="sim-kpi-icon sim-well-indigo"><i class="bi bi-heart-pulse"></i></div></div></div>
        <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">K1 • Perangkat &amp; Jurnal</div><div class="sim-kpi-value">${m.k1}%</div><div class="sim-kpi-sub">Live Query SIAKAD</div></div><div class="sim-kpi-icon sim-well-amber"><i class="bi bi-mortarboard"></i></div></div></div>
        <div class="col-6 col-xl-3"><div class="sim-kpi-card"><div><div class="sim-kpi-label">K2 • Utilisasi Sarpras</div><div class="sim-kpi-value">${m.util}%</div><div class="sim-kpi-sub">Live Query Bengkel &amp; Perpus</div></div><div class="sim-kpi-icon sim-well-slate"><i class="bi bi-tools"></i></div></div></div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="sim-card h-100">
            <div class="sim-card-header">
              <h2 class="sim-card-title"><i class="bi bi-bar-chart-line-fill text-primary"></i> Portal SPMI — Auto-Link Live Query BAN-PDM</h2>
              ${!readOnly ? '<button class="btn-sim btn-soft-slate btn-sim-sm" onclick="SimDemo.go(\'asesor\')"><i class="bi bi-eye"></i> Mode Asesor</button>' : '<span class="sim-badge sim-badge-slate">READ-ONLY</span>'}
            </div>
            <div class="sim-table-wrap">
              <table class="sim-table">
                <thead><tr><th>Kode</th><th>Indikator BAN-PDM</th><th>Target</th><th>Live / Bukti</th><th class="text-end">Uji Petik</th></tr></thead>
                <tbody>
                  ${m.indikators.map((ind) => `<tr>
                    <td class="font-mono-code fw-bold text-primary">${ind.kode}</td>
                    <td><div class="fw-semibold">${ind.nama}</div><div class="small text-muted">${ind.sub}</div></td>
                    <td class="font-mono-code">${ind.target}</td>
                    <td><span class="sim-badge ${ind.ok?'sim-badge-emerald':'sim-badge-amber'}">${ind.live}</span></td>
                    <td class="text-end"><button class="btn-sim btn-soft-indigo btn-sim-sm" onclick="SimDemo.drillSpmi('${ind.key}')">Live →</button></td>
                  </tr>`).join('')}
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="sim-card h-100 p-3">
            <div class="fw-bold small text-center mb-2">Grafik Capaian Mutu vs Target (%)</div>
            <canvas id="demoSpmiChart" height="240"></canvas>
          </div>
        </div>
      </div>

      <div class="sim-card mb-4">
        <div class="sim-card-header">
          <h3 class="sim-card-title"><i class="bi bi-file-earmark-check text-primary"></i> Dokumen Kebijakan Statis (KSP, SK &amp; SOP)</h3>
          ${!readOnly ? '<button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.createEntity(\'dokumen\')"><i class="bi bi-plus-lg"></i> Tambah Dokumen</button>' : ''}
        </div>
        <div class="sim-card-body">
          <div class="row g-2">
            ${db.spmiDokumens.map((d) => `
              <div class="col-md-6">
                <div class="sim-glass-subcard d-flex justify-content-between align-items-center gap-2">
                  <div>
                    <span class="sim-badge sim-badge-indigo">${esc(d.kategori)}</span>
                    <div class="fw-semibold small mt-1">${esc(d.judul)}</div>
                    <div class="font-mono-code text-muted" style="font-size:0.72rem">${esc(d.nomor)}</div>
                  </div>
                  ${!readOnly ? `<button class="btn-icon-sm btn-soft-amber flex-shrink-0" title="Edit Dokumen Kebijakan" onclick="SimDemo.editEntity('dokumen',${d.id})"><i class="bi bi-pencil-square"></i></button>` : '<span class="sim-badge sim-badge-emerald">Disahkan</span>'}
                </div>
              </div>
            `).join('')}
          </div>
        </div>
      </div>

      <div class="sim-card">
        <div class="sim-card-header">
          <h3 class="sim-card-title"><i class="bi bi-check2-all text-success"></i> Siklus PPEPP: Evaluasi AMI, RTL &amp; Pengesahan Kepala Sekolah</h3>
          ${!readOnly ? '<button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.createEntity(\'rtl\')"><i class="bi bi-plus-lg"></i> Tambah Temuan / RTL</button>' : ''}
        </div>
        <div class="sim-table-wrap">
          <table class="sim-table">
            <thead><tr><th>Indikator</th><th>Temuan &amp; RTL</th><th>PIC &amp; Tenggat</th><th class="text-end">Aksi &amp; Pengesahan</th></tr></thead>
            <tbody>
              ${db.spmiRtls.map((r) => `<tr>
                <td class="fw-semibold">${esc(r.kode)} ${esc(r.indikator)}</td>
                <td><div class="small fw-semibold">${esc(r.temuan)}</div><div class="small text-muted">RTL: ${esc(r.rtl)}</div></td>
                <td><div class="small fw-semibold">${esc(r.pic)}</div><div class="font-mono-code small text-muted">${esc(r.tenggat)}</div></td>
                <td class="text-end">
                  <div class="sim-btn-cluster justify-content-end">
                    ${!readOnly ? `<button class="btn-icon-sm btn-soft-amber" title="Edit RTL" onclick="SimDemo.editEntity('rtl',${r.id})"><i class="bi bi-pencil-square"></i></button>` : ''}
                    ${r.disahkan ? '<span class="sim-badge sim-badge-emerald"><i class="bi bi-patch-check-fill"></i> Disahkan Kepsek</span>' : (!readOnly ? `<button class="btn-sim btn-soft-emerald btn-sim-sm" onclick="SimDemo.approveRtl(${r.id})">Sahkan Kepsek</button>` : '<span class="sim-badge sim-badge-amber">Menunggu</span>')}
                  </div>
                </td>
              </tr>`).join('')}
            </tbody>
          </table>
        </div>
      </div>
    `;
  }

  global.SimModulesB = { renderLapor, renderBk, renderSarpras, renderSiakad, renderSpmi };
})(window);
