/* ==========================================================================
   SIM SMKN 1 Masbagik Demo — Modules Part A
   Dashboard, Master Data + CSV + Kartu CR80, E-Presensi + WA, Portal Izin Ortu
   ========================================================================== */
(function (global) {
  'use strict';

  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (m) => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
  const badge = (st) => {
    const s = String(st || '').toLowerCase();
    if (['hadir','valid','disetujui','sent','terkirim','baik','selesai','disahkan','terisi'].includes(s)) return 'sim-badge-emerald';
    if (['terlambat','pending','revisi','rusak ringan','sakit','izin','dipinjam','sedang'].includes(s)) return 'sim-badge-amber';
    if (['alfa','ditolak','berat','bolos jam','rusak berat','hilang','kosong'].includes(s)) return 'sim-badge-rose';
    return 'sim-badge-indigo';
  };

  function renderDashboard(db, uiState) {
    const role = db.role || 'admin';
    const meta = db.rolesMeta[role] || db.rolesMeta.admin;
    const appsAuth = SimStore.getAuthorizedApps(role);
    const activeCat = (uiState && uiState.cat) || 'all';
    const query = ((uiState && uiState.search) || '').toLowerCase().trim();

    const pendLapor = db.pelanggarans.filter((p) => p.status === 'pending').length;
    const pendIzin = db.izins.filter((i) => i.status === 'pending').length;
    const pendWa = db.waOutbox.filter((w) => w.status === 'pending').length;
    const pendPerangkat = db.perangkats.filter((p) => p.status === 'pending').length;
    const pinjamAktif = db.sirkulasis.filter((s) => s.status === 'dipinjam').length;
    const rtlPending = db.spmiRtls.filter((r) => !r.disahkan).length;

    const isWakaOrExec = ['admin', 'waka_kurikulum', 'kepsek'].includes(role);
    const hr = new Date().getHours();
    const greeting = hr < 11 ? 'Selamat Pagi' : (hr < 15 ? 'Selamat Siang' : (hr < 18 ? 'Selamat Sore' : 'Selamat Malam'));

    const badges = {
      presensi: pendIzin + pendWa,
      bk: pendLapor,
      siakad: isWakaOrExec ? pendPerangkat : 0,
      sarpras: pinjamAktif,
      spmi: rtlPending,
    };

    const roleSubs = {
      siakad: isWakaOrExec ? 'Dashboard Waka & KBM' : 'Dashboard Guru & Jurnal',
      presensi: ['admin', 'piket'].includes(role) ? 'Scan Gerbang & WA' : 'Rekap & Validasi Izin',
      bk: role === 'bk' ? 'Ruang Privat & Surat' : 'Validasi & Prestasi',
      master: role === 'piket' ? 'Studio Kartu CR80' : 'Siswa, Guru & CR80',
      spmi: role === 'asesor' ? 'Mode Asesor Read-Only' : 'Muara BAN-PDM PPEPP',
    };

    const categories = [
      ['all', 'Semua'],
      ['pondasi', 'Pondasi'],
      ['kesiswaan', 'Kesiswaan & BK'],
      ['akademik', 'Akademik'],
      ['sarpras', 'Sarpras'],
      ['mutu', 'Mutu SPMI'],
    ];

    const filteredApps = appsAuth.filter((a) => {
      const okCat = activeCat === 'all' || a.cat === activeCat;
      const subTxt = (roleSubs[a.key] || a.sub || '').toLowerCase();
      const okQ = !query || a.name.toLowerCase().includes(query) || a.short.toLowerCase().includes(query) || subTxt.includes(query);
      return okCat && okQ;
    });

    const dockApps = appsAuth.slice(0, 4);

    return `
      <section class="sim-launchpad-hero">
        <div class="sim-ta-pulse-pill glass-panel">
          <span class="sim-pulse-dot"></span>
          <span>Tahun Ajaran Aktif ${esc(db.taActive)}</span>
        </div>
        <h1 class="sim-launchpad-greeting">${greeting}, ${esc(meta.name)} — ${esc(meta.label)}</h1>
        <p class="sim-launchpad-sub">
          ${role === 'asesor'
            ? 'Mode Read-Only Asesor aktif: tinjau seluruh bukti kinerja lintas modul tanpa risiko perubahan.'
            : `Sentuh ikon aplikasi di bawah untuk membuka dashboard glossy khusus peran Anda (${appsAuth.length} aplikasi aktif).`}
        </p>

        <div class="sim-cat-pills">
          ${categories.map(([cid, clbl]) => `
            <button type="button" onclick="SimDemo.setCategory('${cid}')" class="glass-pill ${activeCat === cid ? 'active' : ''}">${clbl}</button>
          `).join('')}
        </div>
      </section>

      ${filteredApps.length ? `
        <div class="sim-launcher-grid">
          ${filteredApps.map((app, idx) => {
            const bCount = badges[app.key] || 0;
            const subText = roleSubs[app.key] || app.sub;
            return `
              <a href="javascript:void(0)" onclick="SimDemo.openApp('${app.key}')" class="sim-app-tile" style="animation-delay:${idx * 40}ms">
                <div class="sim-app-tile-icon-box">
                  <div class="sim-squircle ${esc(app.sq)}">
                    <i class="bi ${esc(app.icon)}"></i>
                  </div>
                  ${bCount > 0 ? `<span class="sim-icon-badge">${bCount}</span>` : ''}
                  ${role === 'asesor' ? `<span class="sim-icon-state ro" title="Mode Read-Only"><i class="bi bi-eye-fill"></i></span>` : ''}
                </div>
                <div class="sim-app-title">${esc(app.short)}</div>
                <div class="sim-app-desc">${esc(subText)}</div>
              </a>
            `;
          }).join('')}
        </div>
      ` : `
        <div class="text-center py-5 glass-panel rounded-4 mx-auto" style="max-width:420px">
          <div class="fw-bold mb-1">Aplikasi tidak ditemukan</div>
          <div class="small text-muted mb-3">Coba kata kunci lain atau tekan Reset Filter di Dock bawah.</div>
          <button type="button" onclick="SimDemo.resetFilters()" class="btn-sim btn-sim-outline btn-sim-sm">Reset Filter</button>
        </div>
      `}

      <!-- Floating Glossy macOS Dock -->
      <div class="sim-floating-dock-wrap">
        <div class="sim-floating-dock">
          ${dockApps.map((a) => `
            <button type="button" onclick="SimDemo.openApp('${a.key}')" class="sim-squircle sim-dock-item ${esc(a.sq)} border-0">
              <span class="sim-dock-tooltip">${esc(a.short)}</span>
              <i class="bi ${esc(a.icon)}"></i>
            </button>
          `).join('')}
          <div class="sim-dock-divider"></div>
          <button type="button" onclick="SimDemo.openPublicIzin()" class="sim-squircle sim-dock-item sq-kartu border-0">
            <span class="sim-dock-tooltip">Portal Izin Ortu</span>
            <i class="bi bi-envelope-paper-heart-fill"></i>
          </button>
          <button type="button" onclick="SimDemo.resetFilters()" class="sim-squircle sim-dock-item sq-slate border-0">
            <span class="sim-dock-tooltip">Reset Filter</span>
            <i class="bi bi-arrow-counterclockwise"></i>
          </button>
        </div>
      </div>
    `;
  }

  function renderMaster(db, subTab) {
    const tab = subTab || 'siswa';
    return `
      <div class="sim-card mb-3">
        <div class="sim-card-body py-3">
          <div class="sim-toolbar">
            <div class="sim-segmented">
              <button class="sim-seg-btn ${tab==='siswa'?'active':''}" onclick="SimDemo.go('master','siswa')"><i class="bi bi-people"></i> Data Siswa (${db.siswas.length})</button>
              <button class="sim-seg-btn ${tab==='guru'?'active':''}" onclick="SimDemo.go('master','guru')"><i class="bi bi-person-badge"></i> Guru &amp; Staf (${db.gurus.length})</button>
              <button class="sim-seg-btn ${tab==='rombel'?'active':''}" onclick="SimDemo.go('master','rombel')"><i class="bi bi-diagram-3"></i> Rombel &amp; Wali Kelas</button>
              <button class="sim-seg-btn ${tab==='kartu'?'active':''}" onclick="SimDemo.go('master','kartu')"><i class="bi bi-credit-card-2-front"></i> Studio Kartu CR80</button>
            </div>
            <div class="sim-btn-cluster">
              ${db.role !== 'asesor' ? '<button class="btn-sim btn-soft-indigo btn-sim-sm" onclick="SimDemo.importSampleCsv()"><i class="bi bi-file-earmark-spreadsheet"></i> Import CSV Dapodik</button>' : '<span class="sim-badge sim-badge-slate"><i class="bi bi-eye"></i> Read-Only Asesor</span>'}
              ${db.role !== 'asesor' && tab === 'siswa' ? '<button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.createEntity(\'siswa\')"><i class="bi bi-plus-lg"></i> Tambah Siswa</button>' : ''}
              ${db.role !== 'asesor' && tab === 'guru' ? '<button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.createEntity(\'guru\')"><i class="bi bi-plus-lg"></i> Tambah Guru/Staf</button>' : ''}
              ${db.role !== 'asesor' && tab === 'rombel' ? '<button class="btn-sim btn-sim-primary btn-sim-sm" onclick="SimDemo.createEntity(\'rombel\')"><i class="bi bi-plus-lg"></i> Tambah Rombel</button>' : ''}
            </div>
          </div>
        </div>
      </div>

      ${tab === 'siswa' ? `
        <div class="sim-card">
          <div class="sim-card-header">
            <h2 class="sim-card-title"><i class="bi bi-people text-primary"></i> Daftar Peserta Didik (Wali Kelas vs Guru Wali)</h2>
            <button class="btn-sim btn-soft-emerald btn-sim-sm" onclick="SimDemo.go('master','kartu')"><i class="bi bi-printer"></i> Studio Kartu CR80</button>
          </div>
          <div class="sim-table-wrap">
            <table class="sim-table" data-sim-dt>
              <thead><tr><th>Siswa</th><th>Kode Scan (NIS / NISN)</th><th>Rombel</th><th>Guru Wali</th><th>WA Ortu</th><th class="text-end" data-nosort="1">Aksi</th></tr></thead>
              <tbody>
                ${db.siswas.map((s) => `
                  <tr>
                    <td><div class="fw-semibold">${esc(s.nama)}</div><div class="small text-muted">${s.jk === 'P' ? 'Perempuan' : 'Laki-laki'}${s.pkl ? ' • <span class="sim-badge sim-badge-indigo">PKL</span>' : ''}</div></td>
                    <td><span class="sim-badge sim-badge-indigo font-mono-code">${esc(s.nis)}</span><div class="font-mono-code text-muted small">NISN: ${esc(s.nisn)}</div></td>
                    <td class="fw-semibold">${esc(s.rombel)}</td>
                    <td>${esc(s.guru_wali)}</td>
                    <td class="font-mono-code">${esc(s.no_wa)}</td>
                    <td class="text-end">
                      <div class="btn-icon-group">
                        ${db.role !== 'asesor' ? `<button class="btn-icon-sm btn-soft-amber" title="Edit Data Siswa" onclick="SimDemo.editEntity('siswa',${s.id})"><i class="bi bi-pencil-square"></i></button>` : ''}
                        <button class="btn-icon-sm btn-soft-indigo" title="Pratinjau Kartu CR80" onclick="SimDemo.previewCard('siswa',${s.id})"><i class="bi bi-credit-card-2-front"></i></button>
                        <button class="btn-icon-sm btn-soft-emerald" title="Tes Scan Gerbang" onclick="SimDemo.quickScan('${s.nis}')"><i class="bi bi-qr-code-scan"></i></button>
                      </div>
                    </td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
        </div>
      ` : tab === 'guru' ? `
        <div class="sim-card">
          <div class="sim-card-header"><h2 class="sim-card-title"><i class="bi bi-person-badge text-success"></i> Data Pendidik &amp; Staf (Emerald / Slate)</h2></div>
          <div class="sim-table-wrap">
            <table class="sim-table" data-sim-dt>
              <thead><tr><th>Nama</th><th>NIP / Kode Scan</th><th>Kategori</th><th>Jabatan</th><th>No. WA</th><th class="text-end" data-nosort="1">Aksi</th></tr></thead>
              <tbody>
                ${db.gurus.map((g) => `
                  <tr>
                    <td class="fw-semibold">${esc(g.nama)}</td>
                    <td class="font-mono-code">${esc(g.nip)}</td>
                    <td><span class="sim-badge ${g.jenis==='Staf'?'sim-badge-slate':'sim-badge-emerald'}">${esc(g.jenis)}</span></td>
                    <td>${esc(g.jabatan)}</td>
                    <td class="font-mono-code">${esc(g.no_wa)}</td>
                    <td class="text-end">
                      <div class="btn-icon-group">
                        ${db.role !== 'asesor' ? `<button class="btn-icon-sm btn-soft-amber" title="Edit Guru/Staf" onclick="SimDemo.editEntity('guru',${g.id})"><i class="bi bi-pencil-square"></i></button>` : ''}
                        <button class="btn-icon-sm btn-soft-emerald" title="Pratinjau Kartu CR80" onclick="SimDemo.previewCard('guru',${g.id})"><i class="bi bi-credit-card-2-front"></i></button>
                      </div>
                    </td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
        </div>
      ` : tab === 'rombel' ? `
        <div class="sim-card">
          <div class="sim-card-header"><h2 class="sim-card-title"><i class="bi bi-diagram-3 text-primary"></i> Master Rombel &amp; Wali Kelas Terikat</h2></div>
          <div class="sim-table-wrap">
            <table class="sim-table">
              <thead><tr><th>Rombel</th><th>Tingkat</th><th>Jurusan</th><th>Wali Kelas</th><th class="text-end">Edit</th></tr></thead>
              <tbody>
                ${db.rombels.map((r) => `<tr><td class="fw-bold">${esc(r.nama)}</td><td><span class="sim-badge sim-badge-slate">Kelas ${esc(r.tingkat)}</span></td><td>${esc(r.jurusan)}</td><td><i class="bi bi-person-check text-success me-1"></i>${esc(r.wali)}</td><td class="text-end">${db.role !== 'asesor' ? `<button class="btn-icon-sm btn-soft-amber" title="Edit Rombel & Wali Kelas" onclick="SimDemo.editEntity('rombel',${r.id})"><i class="bi bi-pencil-square"></i></button>` : '—'}</td></tr>`).join('')}
              </tbody>
            </table>
          </div>
        </div>
      ` : renderCardStudio(db)}
    `;
  }

  function renderCardStudio(db) {
    const s = db.siswas[0];
    const g = db.gurus[4];
    const st = db.gurus[8];
    const makeCard = (theme, badgeLbl, nama, l1, l2, l3, code) => `
      <div class="cr80-card">
        <div class="cr80-header ${theme}">
          <div style="display:flex;align-items:center;gap:5px"><img src="assets/img/logo-smkn1-masbagik.png" alt="Logo" style="width:16px;height:16px;background:#fff;border-radius:3px;padding:1px"><span style="font-size:8pt;font-weight:800">SMK NEGERI 1 MASBAGIK</span></div>
          <span style="font-size:6pt;font-weight:700;background:rgba(255,255,255,0.22);padding:2px 6px;border-radius:99px">${badgeLbl}</span>
        </div>
        <div style="padding:2.5mm 3mm;display:flex;align-items:center;gap:2.5mm;flex:1">
          <div style="width:14mm;height:19mm;border-radius:2mm;background:#eef2ff;border:0.3mm solid #c7d2fe;display:flex;align-items:center;justify-content:center;font-size:6.5pt;color:#4f46e5;font-weight:700;flex-shrink:0">FOTO<br>3×4</div>
          <div style="flex:1;min-width:0;line-height:1.28">
            <div style="font-size:8.2pt;font-weight:800;color:#0f172a;text-transform:uppercase">${esc(nama)}</div>
            <div style="font-size:6.4pt;color:#475569;font-family:monospace">${esc(l1)}</div>
            <div style="font-size:6.6pt;color:#334155;font-weight:600">${esc(l2)}</div>
            <div style="font-size:6.2pt;color:#64748b">${esc(l3)}</div>
          </div>
          <div class="demo-qr" data-code="${esc(code)}"></div>
        </div>
        <div style="padding:1.2mm 3mm 1.8mm;border-top:0.25mm solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;background:#f8fafc">
          <div class="demo-bc" data-code="${esc(code)}" style="width:45mm"></div>
          <div style="text-align:right;font-size:5.8pt;color:#64748b;line-height:1.2"><div style="font-weight:700;color:#334155">TA 2026/2027</div><div>Berlaku Selama Aktif</div></div>
        </div>
      </div>
    `;
    return `
      <div class="sim-card">
        <div class="sim-card-header">
          <div>
            <h2 class="sim-card-title"><i class="bi bi-credit-card-2-front text-primary"></i> Studio Kartu Warga CR80 (85,6 × 53,98 mm — Code-128 &amp; QR)</h2>
            <div class="small text-muted">Indigo: Siswa • Emerald: Guru • Slate: Staf — siap cetak langsung ke printer PVC/A4</div>
          </div>
          <button class="btn-sim btn-sim-primary btn-sim-sm" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / Save PDF</button>
        </div>
        <div class="sim-card-body d-flex flex-wrap gap-4 justify-content-center">
          ${makeCard('cr80-siswa', 'KARTU PELAJAR', s.nama, 'NIS: ' + s.nis + ' / ' + s.nisn, 'Kelas: ' + s.rombel, s.jurusan, s.nis)}
          ${makeCard('cr80-guru',  'KARTU PENDIDIK', g.nama, 'NIP: ' + g.nip, 'Status: Pendidik', g.jabatan, g.nip)}
          ${makeCard('cr80-staf',  'KARTU STAF', st.nama, 'NIP: ' + st.nip, 'Status: Staf TU', st.jabatan, st.nip)}
        </div>
      </div>
    `;
  }

  function renderPresensiScan(db, uiState) {
    const fb = uiState && uiState.lastScan;
    const fbStyle = !fb
      ? 'background:var(--subcard-bg);border:1.5px dashed var(--glass-border)'
      : (fb.type === 'success'
        ? 'background:rgba(16,185,129,0.16);border:1.5px solid rgba(16,185,129,0.45)'
        : (fb.type === 'warning'
          ? 'background:rgba(245,158,11,0.16);border:1.5px solid rgba(245,158,11,0.45)'
          : 'background:rgba(244,63,94,0.16);border:1.5px solid rgba(244,63,94,0.45)'));

    return `
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="sim-card h-100">
            <div class="sim-card-header">
              <h2 class="sim-card-title"><i class="bi bi-qr-code-scan text-success"></i> Kios Scan E-Presensi (&lt;100 ms)</h2>
              <span class="sim-badge sim-badge-indigo font-mono-code">WITA LIVE</span>
            </div>
            <div class="sim-card-body">
              <form onsubmit="event.preventDefault(); SimDemo.quickScan(document.getElementById('demoScanInput').value)">
                <label class="form-label">Scanner USB / Bluetooth atau NIS Siswa</label>
                <div class="input-group mb-3">
                  <span class="input-group-text"><i class="bi bi-upc-scan text-primary"></i></span>
                  <input type="text" id="demoScanInput" class="form-control form-control-lg font-mono-code" placeholder="Ketik 2026004 atau 2026007..." autofocus>
                  <button class="btn-sim btn-sim-primary" type="submit"><i class="bi bi-lightning-fill"></i> Proses</button>
                </div>
              </form>
              <div class="small text-muted mb-2">Tes cepat 1 klik (simulasi tap kartu siswa):</div>
              <div class="sim-btn-cluster mb-4">
                ${db.siswas.slice(0, 6).map((s) => `<button type="button" class="btn-sim btn-soft-indigo btn-sim-sm font-mono-code" onclick="SimDemo.quickScan('${s.nis}')">${s.nis} • ${esc(s.nama.split(' ')[0])}</button>`).join('')}
              </div>
              <div id="demoScanFb" class="p-3 rounded-4 text-center mb-4" style="${fbStyle}">
                <div class="fw-bold">${fb ? esc(fb.title) : 'Siap Menerima Scan Kartu Warga'}</div>
                <div class="small text-muted mt-1">${fb ? esc(fb.detail) : 'Setiap scan langsung dicatat + antre WA ke orang tua secara asinkron.'}</div>
              </div>
              <div class="sim-btn-cluster">
                ${db.role !== 'asesor' ? '<button type="button" class="btn-sim btn-soft-rose btn-sim-sm w-100" onclick="SimDemo.closeDailyAlfa()"><i class="bi bi-calendar-x"></i> Tutup Presensi Hari Ini (Generate Alfa &amp; Antre WA)</button>' : ''}
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="sim-card h-100">
            <div class="sim-card-header">
              <h2 class="sim-card-title"><i class="bi bi-list-check text-primary"></i> Log Scan Hari Ini (${db.presensi.length} siswa)</h2>
              <div class="sim-btn-cluster">
                <button class="btn-sim btn-soft-emerald btn-sim-sm" onclick="SimDemo.go('wa')"><i class="bi bi-whatsapp"></i> WA Outbox</button>
                <button class="btn-sim btn-soft-indigo btn-sim-sm" onclick="SimDemo.go('presensi_rekap')">Rekap &amp; Izin →</button>
              </div>
            </div>
            <div class="sim-table-wrap">
              <table class="sim-table">
                <thead><tr><th>Siswa</th><th>Kelas</th><th>Masuk</th><th>Pulang</th><th>Status</th><th class="text-end">Edit</th></tr></thead>
                <tbody>
                  ${db.presensi.map((p) => {
                    const s = db.siswas.find((x) => x.id === p.id_siswa) || {};
                    return `<tr><td><div class="fw-semibold">${esc(s.nama)}</div><div class="font-mono-code text-muted">${esc(s.nis)}</div></td><td>${esc(s.rombel)}</td><td class="font-mono-code">${esc(p.jam_masuk || '-')}</td><td class="font-mono-code">${esc(p.jam_pulang || '-')}</td><td><span class="sim-badge ${badge(p.status)}">${esc(p.status)}</span></td><td class="text-end">${db.role !== 'asesor' ? `<button class="btn-icon-sm btn-soft-amber" title="Edit / Koreksi Presensi" onclick="SimDemo.editEntity('presensi',${p.id})"><i class="bi bi-pencil-square"></i></button>` : '—'}</td></tr>`;
                  }).join('')}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function renderPresensiRekap(db, subTab) {
    const tab = subTab || 'izin';
    const roleMeta = db.rolesMeta[db.role] || {};
    const filteredSiswa = db.role === 'wali_kelas'
      ? db.siswas.filter((s) => s.id_rombel === roleMeta.rombelId)
      : (db.role === 'guru_wali' ? db.siswas.filter((s) => s.id_guru_wali === roleMeta.guruId) : db.siswas);

    return `
      <div class="sim-card mb-3">
        <div class="sim-card-body py-3 sim-toolbar">
          <div class="sim-segmented">
            <button class="sim-seg-btn ${tab==='rekap'?'active':''}" onclick="SimDemo.go('presensi_rekap','rekap')"><i class="bi bi-table"></i> Rekap Siswa</button>
            <button class="sim-seg-btn ${tab==='izin'?'active':''}" onclick="SimDemo.go('presensi_rekap','izin')"><i class="bi bi-envelope-check"></i> Validasi Izin (${db.izins.filter(i=>i.status==='pending').length})</button>
            <button class="sim-seg-btn ${tab==='wa'?'active':''}" onclick="SimDemo.go('wa')"><i class="bi bi-whatsapp"></i> Antrean WA Outbox</button>
          </div>
          ${db.role==='wali_kelas'||db.role==='guru_wali' ? '<span class="sim-badge sim-badge-indigo"><i class="bi bi-lock-fill"></i> Terkunci Otomatis ke Kelas/Dampingan Anda</span>' : '<button class="btn-sim btn-soft-emerald btn-sim-sm" onclick="SimDemo.go(\'izin_ortu\')"><i class="bi bi-envelope-paper-heart"></i> Uji Portal Izin Ortu</button>'}
        </div>
      </div>

      ${tab === 'rekap' ? `
        <div class="sim-card">
          <div class="sim-card-header"><h2 class="sim-card-title">Rekap Kehadiran Multi-Peran</h2></div>
          <div class="sim-table-wrap">
            <table class="sim-table" data-sim-dt>
              <thead><tr><th>Siswa</th><th>Kelas</th><th class="text-center">H</th><th class="text-center">T</th><th class="text-center">S/I</th><th class="text-center">A</th><th class="text-end">%</th></tr></thead>
              <tbody>
                ${filteredSiswa.map((s) => {
                  const rows = db.presensi.filter((p) => p.id_siswa === s.id);
                  const H = rows.filter((p) => p.status === 'Hadir').length;
                  const T = rows.filter((p) => p.status === 'Terlambat').length;
                  const SI = rows.filter((p) => p.status === 'Sakit' || p.status === 'Izin').length;
                  const A = rows.filter((p) => p.status === 'Alfa').length;
                  const tot = H + T + SI + A;
                  const pct = tot ? Math.round(((H + T) / tot) * 100) : 100;
                  return `<tr><td><div class="fw-semibold">${esc(s.nama)}</div><div class="font-mono-code text-muted">${esc(s.nis)}</div></td><td>${esc(s.rombel)}</td><td class="text-center fw-bold text-success">${H}</td><td class="text-center fw-bold text-warning">${T}</td><td class="text-center">${SI}</td><td class="text-center fw-bold text-danger">${A}</td><td class="text-end"><span class="sim-badge ${pct>=90?'sim-badge-emerald':'sim-badge-amber'}">${pct}%</span></td></tr>`;
                }).join('')}
              </tbody>
            </table>
          </div>
        </div>
      ` : `
        <div class="sim-card">
          <div class="sim-card-header"><h2 class="sim-card-title"><i class="bi bi-envelope-check text-success"></i> Validasi Pengajuan Izin / Sakit Orang Tua</h2></div>
          <div class="sim-table-wrap">
            <table class="sim-table">
              <thead><tr><th>Siswa</th><th>Jenis &amp; Tanggal</th><th>Alasan</th><th>Status</th><th class="text-end">Aksi Wali Kelas</th></tr></thead>
              <tbody>
                ${db.izins.map((iz) => {
                  const s = db.siswas.find((x) => x.id === iz.id_siswa) || {};
                  return `<tr>
                    <td><div class="fw-semibold">${esc(s.nama)}</div><div class="small text-muted">${esc(s.rombel)}</div></td>
                    <td><span class="sim-badge ${badge(iz.jenis)}">${esc(iz.jenis)}</span><div class="font-mono-code small mt-1">${esc(iz.mulai)} s.d ${esc(iz.selesai)}</div></td>
                    <td>${esc(iz.alasan)}</td>
                    <td><span class="sim-badge ${badge(iz.status)}">${esc(iz.status)}</span></td>
                    <td class="text-end">
                      ${iz.status === 'pending' && db.role !== 'asesor' ? `
                        <div class="sim-btn-cluster justify-content-end">
                          <button class="btn-sim btn-soft-emerald btn-sim-sm" onclick="SimDemo.decideIzin(${iz.id},'disetujui')"><i class="bi bi-check-lg"></i> Setujui</button>
                          <button class="btn-sim btn-soft-rose btn-sim-sm" onclick="SimDemo.decideIzin(${iz.id},'ditolak')"><i class="bi bi-x-lg"></i> Tolak</button>
                        </div>
                      ` : `<span class="small text-muted">${esc(iz.catatan || 'Tuntas')}</span>`}
                    </td>
                  </tr>`;
                }).join('')}
              </tbody>
            </table>
          </div>
        </div>
      `}
    `;
  }

  function renderIzinOrtu(db) {
    return `
      <div class="sim-mobile-shell p-0">
        <div class="sim-card mb-3">
          <div class="sim-card-header">
            <div>
              <h2 class="sim-card-title"><i class="bi bi-envelope-paper-heart text-success"></i> Portal Izin Publik Orang Tua (Tanpa Login)</h2>
              <div class="small text-muted">Verifikasi NISN + Tanggal Lahir • Langsung masuk antrean Wali Kelas</div>
            </div>
          </div>
          <div class="sim-card-body">
            <div class="row g-2 mb-3">
              <div class="col-6"><label class="form-label">NISN Anak</label><input id="ortuNisn" class="form-control font-mono-code" value="0091000001"></div>
              <div class="col-6"><label class="form-label">Tanggal Lahir</label><input id="ortuDob" type="date" class="form-control" value="2009-04-12"></div>
            </div>
            <button class="btn-sim btn-soft-indigo w-100 mb-3" onclick="SimDemo.verifyOrtu()"><i class="bi bi-shield-check"></i> 1. Cek &amp; Verifikasi Identitas Anak</button>
            <div id="ortuFormWrap" class="d-none">
              <div id="ortuVerifiedBox" class="p-3 rounded-3 mb-3 small fw-bold" style="background:#ecfdf5;color:#047857;border:1px solid #a7f3d0"></div>
              <div class="row g-2 mb-3">
                <div class="col-6"><label class="form-label">Jenis</label><select id="ortuJenis" class="form-select"><option>Sakit</option><option>Izin</option></select></div>
                <div class="col-6"><label class="form-label">Tanggal</label><input id="ortuTgl" type="date" class="form-control" value="${SimStore.today}"></div>
              </div>
              <div class="mb-3"><label class="form-label">Keterangan / Alasan</label><textarea id="ortuAlasan" rows="2" class="form-control" placeholder="Contoh: Istirahat sakit flu atas saran dokter..."></textarea></div>
              <button class="btn-sim btn-sim-emerald btn-sim-lg w-100" onclick="SimDemo.submitOrtuIzin()"><i class="bi bi-send-fill"></i> 2. Kirim Pengajuan ke Wali Kelas</button>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  function renderWa(db) {
    return `
      <div class="sim-card">
        <div class="sim-card-header">
          <div>
            <h2 class="sim-card-title"><i class="bi bi-whatsapp text-success"></i> Antrean Pengiriman WhatsApp Asinkron (wa_outbox)</h2>
            <div class="small text-muted">Menjaga respons scan gerbang &lt; 100 ms dan mencegah pemblokiran nomor sekolah</div>
          </div>
          <button class="btn-sim btn-sim-emerald btn-sim-sm" onclick="SimDemo.processWa()"><i class="bi bi-send-check"></i> Proses Antrean Sekarang (cron_wa)</button>
        </div>
        <div class="sim-table-wrap">
          <table class="sim-table" data-sim-dt>
            <thead><tr><th>Penerima</th><th>Kategori</th><th>Isi Pesan</th><th>Status</th><th>Waktu</th></tr></thead>
            <tbody>
              ${db.waOutbox.map((w) => `<tr><td><div class="fw-semibold">${esc(w.penerima)}</div><div class="font-mono-code text-muted">${esc(w.tujuan)}</div></td><td><span class="sim-badge sim-badge-slate">${esc(w.kategori)}</span></td><td style="max-width:420px">${esc(w.pesan)}</td><td><span class="sim-badge ${badge(w.status)}">${esc(w.status)}</span></td><td class="font-mono-code small text-muted">${esc(w.waktu)}</td></tr>`).join('')}
            </tbody>
          </table>
        </div>
      </div>
    `;
  }

  global.SimModulesA = { renderDashboard, renderMaster, renderPresensiScan, renderPresensiRekap, renderIzinOrtu, renderWa, esc, badge };
})(window);
