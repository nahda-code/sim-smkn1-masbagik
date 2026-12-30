/* ==========================================================================
   SIM SMKN 1 Masbagik Demo Controller (GitHub Pages /docs)
   ========================================================================== */
(function (global) {
  'use strict';

  const THEME_KEY = 'sim_glossy_theme';
  let currentPage = 'portal';
  let currentSub = '';
  let currentCat = 'all';
  let currentSearch = '';
  let verifiedOrtuSiswa = null;
  let spmiChartInstance = null;
  let loaderTimer = null;

  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (m) => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));

  function getTheme() {
    return localStorage.getItem(THEME_KEY) === 'light' ? 'light' : 'dark';
  }
  function applyTheme(mode) {
    const m = mode === 'light' ? 'light' : 'dark';
    document.documentElement.classList.toggle('theme-dark', m === 'dark');
    document.documentElement.classList.toggle('theme-light', m === 'light');
    localStorage.setItem(THEME_KEY, m);
    document.querySelectorAll('[data-theme-icon]').forEach((el) => {
      el.innerHTML = m === 'dark'
        ? '<i class="bi bi-sun-fill" style="color:#FBBF24"></i>'
        : '<i class="bi bi-moon-stars-fill" style="color:#4F46E5"></i>';
    });
    document.querySelectorAll('[data-theme-label]').forEach((el) => {
      el.textContent = m === 'dark' ? 'Light Glossy' : 'Dark Glossy';
    });
  }
  function updateWitaClocks() {
    const els = document.querySelectorAll('[data-wita-clock]');
    if (!els.length) return;
    const now = new Date();
    const jam = now.toLocaleTimeString('id-ID', { hour12: false, timeZone: 'Asia/Makassar' });
    const tgl = now.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Makassar' });
    els.forEach((el) => {
      el.textContent = el.dataset.witaClock === 'full' ? `${tgl} • ${jam} WITA` : `${jam} WITA`;
    });
  }

  const titles = {
    portal: 'Portal Ekosistem Aplikasi',
    master: 'Master Data & Kartu CR80',
    presensi_scan: 'Kios Scan E-Presensi Dual-Device',
    presensi_rekap: 'Rekap Presensi & Validasi Izin',
    izin_ortu: 'Portal Izin Publik Orang Tua',
    wa: 'Antrean WhatsApp (wa_outbox)',
    lapor: 'Portal Lapor Guru (Mobile-First)',
    bk: 'E-BK, Validasi & Prestasi',
    sarpras: 'Sarpras Bengkel & Kantor Sarana',
    perpus: 'Perpustakaan Digital (Double-Scan)',
    siakad: 'SIAKAD & Kurikulum',
    spmi: 'Portal SPMI & Siklus PPEPP',
    asesor: 'Mode Visitasi Asesor (Read-Only)',
  };

  function getAppScope(page) {
    if (page === 'portal') return 'portal';
    if (page === 'master') return 'master';
    if (['presensi_scan', 'presensi_rekap', 'wa', 'izin_ortu'].includes(page)) return 'presensi';
    if (page === 'lapor') return 'lapor';
    if (page === 'bk') return 'bk';
    if (page === 'sarpras') return 'sarpras';
    if (page === 'perpus') return 'perpus';
    if (page === 'siakad') return 'siakad';
    if (['spmi', 'asesor'].includes(page)) return 'spmi';
    return 'portal';
  }

  function showLoader(message, onDone, delayMs) {
    const el = document.getElementById('simLogoLoader');
    const txt = document.getElementById('simLoaderText');
    if (loaderTimer) {
      clearTimeout(loaderTimer);
      loaderTimer = null;
    }
    if (txt && message) txt.textContent = message;
    if (el) el.classList.add('is-active');
    loaderTimer = setTimeout(() => {
      if (typeof onDone === 'function') onDone();
      setTimeout(() => {
        if (el) el.classList.remove('is-active');
      }, 110);
    }, delayMs ?? 420);
  }

  function buildScopedNavItems(db, scope) {
    const role = db.role;
    const isWaka = ['admin', 'waka_kurikulum', 'kepsek'].includes(role);
    const canScan = ['admin', 'piket'].includes(role);
    const pendIzin = db.izins.filter((i) => i.status === 'pending').length;
    const pendLapor = db.pelanggarans.filter((p) => p.status === 'pending').length;
    const pendWa = db.waOutbox.filter((w) => w.status === 'pending').length;

    if (scope === 'siakad') {
      const items = [
        { section: isWaka ? 'Menu Waka Kurikulum' : 'Menu Akademik Guru' },
        { page: 'siakad', sub: 'monitoring', icon: 'bi-speedometer2', label: isWaka ? 'Dashboard Waka & KBM' : 'Dashboard Guru' },
        { page: 'siakad', sub: 'jurnal', icon: 'bi-journal-text', label: isWaka ? 'Jurnal Mengajar' : 'Jurnal Mengajar Saya' },
        { page: 'siakad', sub: 'perangkat', icon: 'bi-folder2-open', label: isWaka ? 'Validasi Perangkat Ajar' : 'Perangkat Ajar Saya' },
      ];
      if (isWaka) {
        items.push({ page: 'siakad', sub: 'jadwal', icon: 'bi-calendar3', label: 'Jadwal & Kalender PKL' });
        items.push({ page: 'siakad', sub: 'supervisi', icon: 'bi-award', label: 'Supervisi Akademik' });
      }
      return items;
    }
    if (scope === 'presensi') {
      const items = [{ section: 'Menu E-Presensi' }];
      if (canScan) items.push({ page: 'presensi_scan', sub: '', icon: 'bi-qr-code-scan', label: 'Kios Scan Gerbang' });
      items.push({ page: 'presensi_rekap', sub: 'rekap', icon: 'bi-table', label: 'Rekap Kehadiran' });
      items.push({ page: 'presensi_rekap', sub: 'izin', icon: 'bi-clipboard2-check', label: 'Validasi Izin Ortu', badge: pendIzin, bcls: 'sim-badge-amber' });
      if (canScan) items.push({ page: 'wa', sub: '', icon: 'bi-whatsapp', label: 'Antrean WA Outbox', badge: pendWa, bcls: 'sim-badge-indigo' });
      items.push({ page: 'izin_ortu', sub: '', icon: 'bi-envelope-paper-heart', label: 'Form Izin Publik' });
      return items;
    }
    if (scope === 'bk') {
      const items = [{ section: role === 'bk' ? 'Ruang Privat Guru BK' : 'Menu E-BK' }];
      if (role === 'bk') items.push({ page: 'bk', sub: 'konseling', icon: 'bi-lock-fill', label: 'Konseling Privat BK' });
      items.push({ page: 'bk', sub: 'validasi', icon: 'bi-patch-check', label: 'Validasi Laporan', badge: pendLapor, bcls: 'sim-badge-rose' });
      items.push({ page: 'bk', sub: 'ambang', icon: 'bi-shield-exclamation', label: 'Ambang Poin & Surat' });
      items.push({ page: 'bk', sub: 'prestasi', icon: 'bi-trophy', label: 'Galeri Prestasi' });
      return items;
    }
    if (scope === 'lapor') {
      return [{ section: 'Menu Lapor Guru' }, { page: 'lapor', sub: '', icon: 'bi-flag-fill', label: 'Form & Riwayat Laporan' }];
    }
    if (scope === 'perpus') {
      return [{ section: 'Menu Perpustakaan' }, { page: 'perpus', sub: '', icon: 'bi-book-half', label: 'Sirkulasi & Katalog Buku' }];
    }
    if (scope === 'sarpras') {
      return [{ section: 'Menu Sarpras Bengkel' }, { page: 'sarpras', sub: '', icon: 'bi-wrench-adjustable', label: 'Sirkulasi & Aset Bengkel' }];
    }
    if (scope === 'master') {
      if (role === 'piket') {
        return [{ section: 'Kartu Warga CR80' }, { page: 'master', sub: 'kartu', icon: 'bi-credit-card-2-front', label: 'Studio Kartu CR80' }];
      }
      return [
        { section: 'Menu Master Data' },
        { page: 'master', sub: 'siswa', icon: 'bi-people', label: 'Data Siswa & CSV' },
        { page: 'master', sub: 'guru', icon: 'bi-person-badge', label: 'Data Guru & Staf' },
        { page: 'master', sub: 'rombel', icon: 'bi-diagram-3', label: 'Master Rombel' },
        { page: 'master', sub: 'kartu', icon: 'bi-credit-card-2-front', label: 'Studio Kartu CR80' },
      ];
    }
    if (scope === 'spmi') {
      const items = [{ section: 'Menu Portal SPMI' }];
      if (role !== 'asesor') items.push({ page: 'spmi', sub: '', icon: 'bi-award-fill', label: 'Dashboard SPMI (PPEPP)' });
      items.push({ page: 'asesor', sub: '', icon: 'bi-eye', label: 'Mode Visitasi Asesor' });
      return items;
    }
    return [];
  }

  let lastScanFeedback = null;
  let activeCardData = null;
  let activeSuratData = null;

  function renderNotifications(db) {
    const pendWa = db.waOutbox.filter((w) => w.status === 'pending').length;
    const pendIzin = db.izins.filter((i) => i.status === 'pending').length;
    const pendLapor = db.pelanggarans.filter((p) => p.status === 'pending').length;
    const pendPrg = db.perangkats.filter((p) => p.status === 'pending').length;
    const total = pendWa + pendIzin + pendLapor + pendPrg;

    const cntEl = document.getElementById('demoNotifCount');
    const listEl = document.getElementById('demoNotifList');
    if (cntEl) cntEl.textContent = total + ' Aktif';
    if (listEl) {
      listEl.innerHTML = `
        <button type="button" class="sim-notif-item" onclick="SimDemo.openApp('presensi')">
          <div class="fw-bold">E-Presensi &bull; ${pendWa} Antrean WA, ${pendIzin} Izin</div>
          <div class="text-muted" style="font-size:0.72rem">Klik untuk buka validasi izin &amp; antrean WA.</div>
        </button>
        <button type="button" class="sim-notif-item" onclick="SimDemo.openApp('bk')">
          <div class="fw-bold">E-BK &bull; ${pendLapor} Laporan Menunggu Validasi</div>
          <div class="text-muted" style="font-size:0.72rem">Klik untuk buka verifikasi berjenjang E-BK.</div>
        </button>
        <button type="button" class="sim-notif-item" onclick="SimDemo.openApp('siakad')">
          <div class="fw-bold">SIAKAD &bull; ${pendPrg} Perangkat Ajar Pending</div>
          <div class="text-muted" style="font-size:0.72rem">Klik untuk buka monitoring &amp; validasi SIAKAD.</div>
        </button>
      `;
    }
  }

  function renderScopedChrome(db) {
    const scope = getAppScope(currentPage);
    const isPortal = scope === 'portal';
    const meta = db.rolesMeta[db.role] || db.rolesMeta.admin;
    const appMeta = SimStore.APP_META[scope] || { name: 'Portal Ekosistem', icon: 'bi-grid-3x3-gap-fill', sq: 'sq-siakad' };

    document.body.dataset.app = scope;
    document.body.classList.toggle('sim-portal-mode', isPortal);

    const root = document.getElementById('demoRoot');
    if (root) root.className = isPortal ? 'sim-launchpad-wrap' : 'sim-content';

    const portalBrand = document.getElementById('demoTopbarPortalBrand');
    const appControls = document.getElementById('demoTopbarAppControls');
    const searchWrap = document.getElementById('demoPortalSearchWrap');
    const topbarLogout = document.getElementById('demoTopbarLogout');
    const roleSub = document.getElementById('demoTopbarRoleSub');

    if (portalBrand) portalBrand.classList.toggle('d-none', !isPortal);
    if (appControls) {
      appControls.classList.toggle('d-none', isPortal);
      appControls.classList.toggle('d-flex', !isPortal);
    }
    if (searchWrap) {
      searchWrap.classList.toggle('d-md-block', isPortal);
      if (!isPortal) searchWrap.classList.add('d-none');
    }
    if (topbarLogout) topbarLogout.classList.toggle('d-none', !isPortal);
    if (roleSub) roleSub.textContent = meta.label;

    // Sidebar Active App Header
    const sqEl = document.getElementById('demoSidebarAppSq');
    const titleEl = document.getElementById('demoSidebarAppTitle');
    if (sqEl && !isPortal) {
      sqEl.className = `sim-squircle sim-sidebar-app-sq ${appMeta.sq || 'sq-siakad'}`;
      sqEl.innerHTML = `<i class="bi ${esc(appMeta.icon)}"></i>`;
    }
    if (titleEl && !isPortal) titleEl.textContent = appMeta.name;

    // Scoped Sidebar Nav Items (ONLY active app menus — no other app icons)
    const navEl = document.getElementById('demoSidebarNav');
    if (navEl && !isPortal) {
      const items = buildScopedNavItems(db, scope);
      const effectiveSub = currentSub || (currentPage === 'siakad' ? 'monitoring' : (currentPage === 'bk' ? (db.role === 'bk' ? 'konseling' : 'validasi') : (currentPage === 'master' ? 'siswa' : (currentPage === 'presensi_rekap' ? 'izin' : ''))));
      navEl.innerHTML = items.map((it) => {
        if (it.section) return `<div class="sim-nav-section">${esc(it.section)}</div>`;
        const isActive = it.page === currentPage && (!it.sub || it.sub === effectiveSub);
        return `
          <a href="javascript:void(0)" onclick="SimDemo.go('${it.page}','${it.sub || ''}')" class="sim-nav-link ${isActive ? 'active' : ''}">
            <i class="bi ${esc(it.icon)}"></i><span>${esc(it.label)}</span>
            ${it.badge > 0 ? `<span class="sim-nav-pill ${esc(it.bcls || 'sim-badge-indigo')}">${it.badge}</span>` : ''}
          </a>
        `;
      }).join('');
    }

    renderNotifications(db);
  }

  function render() {
    const db = SimStore.get();
    const meta = db.rolesMeta[db.role] || db.rolesMeta.admin;

    document.getElementById('demoPageTitle').textContent = titles[currentPage] || 'Dashboard';
    document.getElementById('demoUserName').textContent = meta.name;
    document.getElementById('demoUserRole').textContent = meta.label;
    document.getElementById('demoAvatar').textContent = meta.initials;
    document.getElementById('demoRoleSelect').value = db.role;

    renderScopedChrome(db);

    const root = document.getElementById('demoRoot');
    let html = '';
    switch (currentPage) {
      case 'master': html = SimModulesA.renderMaster(db, currentSub); break;
      case 'presensi_scan': html = SimModulesA.renderPresensiScan(db, { lastScan: lastScanFeedback }); break;
      case 'presensi_rekap': html = SimModulesA.renderPresensiRekap(db, currentSub); break;
      case 'izin_ortu': html = SimModulesA.renderIzinOrtu(db); break;
      case 'wa': html = SimModulesA.renderWa(db); break;
      case 'lapor': html = SimModulesB.renderLapor(db); break;
      case 'bk': html = SimModulesB.renderBk(db, currentSub); break;
      case 'sarpras': html = SimModulesB.renderSarpras(db, 'sarpras'); break;
      case 'perpus': html = SimModulesB.renderSarpras(db, 'perpus'); break;
      case 'siakad': html = SimModulesB.renderSiakad(db, currentSub); break;
      case 'spmi': html = SimModulesB.renderSpmi(db, false); break;
      case 'asesor': html = SimModulesB.renderSpmi(db, true); break;
      default: html = SimModulesA.renderDashboard(db, { cat: currentCat, search: currentSearch });
    }
    root.innerHTML = html;

    // Post-render: DataTables, JsBarcode, QRCode, Chart.js
    if (window.SimDataTable) SimDataTable.initAll();
    document.querySelectorAll('.demo-bc').forEach((el) => JsBarcode(el, el.dataset.code, { height: 18, fontSize: 8 }));
    document.querySelectorAll('.demo-qr').forEach((el) => new QRCode(el, { text: el.dataset.code, width: 44 }));

    const chartEl = document.getElementById('demoSpmiChart');
    if (chartEl && window.Chart) {
      if (spmiChartInstance) spmiChartInstance.destroy();
      const m = SimStore.computeSpmi();
      const isDark = getTheme() === 'dark';
      const tickColor = isDark ? '#94A3B8' : '#475569';
      const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(15,23,42,0.08)';
      spmiChartInstance = new Chart(chartEl, {
        type: 'bar',
        data: {
          labels: ['Disiplin', 'Kasus BK', 'Jurnal/Prgkt', 'Utilisasi'],
          datasets: [
            { label: 'Realisasi (%)', data: [m.disiplin, m.bkPct, m.k1, m.util], backgroundColor: ['#10B981', '#F43F5E', '#3B82F6', '#06B6D4'], borderRadius: 8 },
            { label: 'Target (%)', data: [90, 95, 85, 50], backgroundColor: 'rgba(148,163,184,0.28)', borderRadius: 8 },
          ],
        },
        options: {
          responsive: true,
          plugins: { legend: { position: 'bottom', labels: { color: tickColor } } },
          scales: {
            x: { ticks: { color: tickColor }, grid: { color: gridColor } },
            y: { beginAtZero: true, max: 100, ticks: { color: tickColor }, grid: { color: gridColor } },
          },
        },
      });
    }
  }

  function showAuthenticatedShell() {
    document.getElementById('demoLoginView').classList.add('d-none');
    document.getElementById('demoAppShell').classList.remove('d-none');
  }

  function showLoginScreen() {
    document.getElementById('demoAppShell').classList.add('d-none');
    document.getElementById('demoLoginView').classList.remove('d-none');
  }

  const SimDemo = {
    toggleTheme() {
      applyTheme(getTheme() === 'dark' ? 'light' : 'dark');
      if (currentPage === 'spmi' || currentPage === 'asesor') render();
    },
    toggleLoginPass(btn) {
      const inp = document.getElementById('loginPass');
      if (!inp) return;
      inp.type = inp.type === 'password' ? 'text' : 'password';
      btn.innerHTML = inp.type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
    },
    setCategory(cat) {
      currentCat = cat || 'all';
      render();
    },
    setSearch(val) {
      currentSearch = String(val || '');
      if (currentPage === 'portal') render();
    },
    resetFilters() {
      currentCat = 'all';
      currentSearch = '';
      const inp = document.getElementById('searchIconInput');
      if (inp) inp.value = '';
      render();
      Swal.fire({ toast: true, icon: 'info', title: 'Filter Launchpad direset.' });
    },
    handleLoginSubmit(event) {
      event.preventDefault();
      const rawUser = String(document.getElementById('loginUser')?.value || '').trim().toLowerCase();
      const db = SimStore.get();
      let matchedRole = 'waka_kurikulum';
      Object.entries(db.rolesMeta).forEach(([rk, meta]) => {
        if (rk === rawUser || (meta.username && meta.username.toLowerCase() === rawUser)) {
          matchedRole = rk;
        }
      });
      this.loginAs(matchedRole);
    },
    loginAs(role) {
      const db = SimStore.get();
      const targetRole = db.rolesMeta[role] ? role : 'admin';
      const meta = db.rolesMeta[targetRole];
      db.role = targetRole;
      SimStore.save();
      sessionStorage.setItem('sim_demo_logged_in', '1');
      showLoader(`Memverifikasi akun ${meta.label}...`, () => {
        showAuthenticatedShell();
        currentPage = targetRole === 'asesor' ? 'asesor' : 'portal';
        currentSub = '';
        currentCat = 'all';
        currentSearch = '';
        render();
        window.scrollTo({ top: 0 });
      }, 480);
    },
    logout() {
      sessionStorage.removeItem('sim_demo_logged_in');
      showLoader('Menutup sesi SSO SMKN 1 Masbagik...', () => {
        showLoginScreen();
        window.scrollTo({ top: 0 });
      }, 380);
    },
    openPublicIzin() {
      sessionStorage.setItem('sim_demo_logged_in', '1');
      showLoader('Membuka Portal Izin Orang Tua...', () => {
        showAuthenticatedShell();
        currentPage = 'izin_ortu';
        currentSub = '';
        render();
        window.scrollTo({ top: 0 });
      }, 380);
    },
    openApp(appKey) {
      const db = SimStore.get();
      const role = db.role;
      const appMeta = SimStore.APP_META[appKey];
      const msg = appMeta ? appMeta.load : 'Membuka aplikasi...';
      let targetPage = 'portal';
      let targetSub = '';
      switch (appKey) {
        case 'siakad':   targetPage = 'siakad'; targetSub = 'monitoring'; break;
        case 'presensi': targetPage = ['admin', 'piket'].includes(role) ? 'presensi_scan' : 'presensi_rekap'; targetSub = targetPage === 'presensi_rekap' ? 'rekap' : ''; break;
        case 'bk':       targetPage = 'bk'; targetSub = role === 'bk' ? 'konseling' : 'validasi'; break;
        case 'lapor':    targetPage = 'lapor'; break;
        case 'perpus':   targetPage = 'perpus'; break;
        case 'sarpras':  targetPage = 'sarpras'; break;
        case 'master':   targetPage = 'master'; targetSub = role === 'piket' ? 'kartu' : 'siswa'; break;
        case 'spmi':     targetPage = role === 'asesor' ? 'asesor' : 'spmi'; break;
        default:         targetPage = 'portal';
      }
      document.body.classList.remove('sim-drawer-open');
      showLoader(msg, () => {
        currentPage = targetPage;
        currentSub = targetSub;
        render();
        window.scrollTo({ top: 0 });
      }, 400);
    },
    backToPortal() {
      document.body.classList.remove('sim-drawer-open');
      showLoader('Kembali ke Portal Icon...', () => {
        currentPage = 'portal';
        currentSub = '';
        render();
        window.scrollTo({ top: 0 });
      }, 340);
    },
    go(page, sub) {
      currentPage = page;
      currentSub = sub || '';
      document.body.classList.remove('sim-drawer-open');
      render();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    },
    switchRole(role) {
      const db = SimStore.get();
      const targetRole = db.rolesMeta[role] ? role : 'admin';
      const meta = db.rolesMeta[targetRole];
      db.role = targetRole;
      SimStore.save();
      showLoader(`Memuat Portal ${meta.label}...`, () => {
        currentPage = targetRole === 'asesor' ? 'asesor' : 'portal';
        currentSub = '';
        currentCat = 'all';
        currentSearch = '';
        render();
        Swal.fire({ toast: true, icon: 'info', title: 'Peran aktif: ' + meta.label });
      }, 420);
    },
    resetDemo() {
      Swal.fire({ icon: 'warning', title: 'Reset Data Demo?', text: 'Seluruh perubahan di browser ini akan dikembalikan ke data awal SMKN 1 Masbagik.', showCancelButton: true, confirmButtonText: 'Ya, Reset' }).then((r) => {
        if (r.isConfirmed) {
          SimStore.reset();
          currentPage = 'portal';
          currentSub = '';
          currentCat = 'all';
          currentSearch = '';
          render();
          Swal.fire({ toast: true, icon: 'success', title: 'Data demo dikembalikan ke kondisi awal.' });
        }
      });
    },
    showProfileInfo() {
      const db = SimStore.get();
      const meta = db.rolesMeta[db.role] || db.rolesMeta.admin;
      const apps = SimStore.getAuthorizedApps(db.role).map((a) => a.short).join(', ');
      Swal.fire({
        icon: 'info',
        title: meta.name,
        text: `Peran aktif: ${meta.label} (${db.taActive}). Aplikasi aktif: ${apps}. Gunakan pemilih peran di kanan atas untuk mencoba peran lain.`,
        confirmButtonText: 'Tutup',
      });
    },
    quickScan(code) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): tidak dapat mencatat scan.' }); return; }
      const nis = String(code || '').trim();
      const s = db.siswas.find((x) => x.nis === nis || x.nisn === nis);
      if (!s) {
        lastScanFeedback = { type: 'error', title: 'Kartu Tidak Dikenal', detail: `NIS / NISN "${nis || '(kosong)'}" tidak ditemukan pada Master Data.` };
        Swal.fire({ toast: true, icon: 'error', title: 'NIS ' + (nis || '(kosong)') + ' tidak ditemukan.' });
        render();
        return;
      }
      const ex = db.presensi.find((p) => p.id_siswa === s.id && p.tanggal === SimStore.today);
      const nowMs = Date.now();
      const jam = new Date(nowMs).toTimeString().slice(0, 5);
      if (!ex) {
        db.presensi.unshift({ id: nowMs, id_siswa: s.id, tanggal: SimStore.today, jam_masuk: jam, jam_pulang: '', status: 'Hadir', metode: 'usb_scanner', last_scan_ms: nowMs });
        SimStore.enqueueWa(s.no_wa, s.ortu, 'presensi_masuk', `[SMKN 1 Masbagik] ${s.nama} (${s.rombel}) tercatat MASUK pukul ${jam} WITA (Tepat Waktu).`);
        SimStore.save();
        lastScanFeedback = { type: 'success', title: `MASUK • ${jam} WITA — ${s.nama} (${s.rombel})`, detail: `Tercatat Hadir (<20 ms) & notifikasi WA masuk antrean ke ${s.ortu}.` };
        Swal.fire({ toast: true, icon: 'success', title: `MASUK • ${jam} WITA — ${s.nama} → WA Outbox` });
      } else if (ex.last_scan_ms && (nowMs - ex.last_scan_ms) < 5 * 60 * 1000) {
        lastScanFeedback = { type: 'warning', title: `Debounce Anti-Duplikat (<5 mnt)`, detail: `${s.nama} baru saja dipindai. Tidak ada duplikasi WA.` };
        Swal.fire({ toast: true, icon: 'warning', title: `Debounce anti-duplikat (<5 mnt): ${s.nama} baru saja dipindai.` });
      } else if (!ex.jam_pulang) {
        ex.jam_pulang = jam;
        ex.last_scan_ms = nowMs;
        SimStore.enqueueWa(s.no_wa, s.ortu, 'presensi_pulang', `[SMKN 1 Masbagik] ${s.nama} (${s.rombel}) tercatat PULANG pukul ${jam} WITA.`);
        SimStore.save();
        lastScanFeedback = { type: 'success', title: `PULANG • ${jam} WITA — ${s.nama} (${s.rombel})`, detail: `Jam pulang tersimpan & WA konfirmasi masuk antrean.` };
        Swal.fire({ toast: true, icon: 'success', title: `PULANG • ${jam} WITA — ${s.nama} → WA Outbox` });
      } else {
        lastScanFeedback = { type: 'warning', title: `Sudah Lengkap Hari Ini`, detail: `${s.nama} sudah tercatat masuk (${ex.jam_masuk}) & pulang (${ex.jam_pulang}).` };
        Swal.fire({ toast: true, icon: 'warning', title: `${s.nama} sudah tercatat masuk & pulang hari ini.` });
      }
      render();
    },
    closeDailyAlfa() {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      let count = 0;
      db.siswas.forEach((s) => {
        if (s.pkl) return;
        const ex = db.presensi.find((p) => p.id_siswa === s.id && p.tanggal === SimStore.today);
        if (!ex) {
          db.presensi.push({ id: Date.now() + s.id, id_siswa: s.id, tanggal: SimStore.today, jam_masuk: '', jam_pulang: '', status: 'Alfa', metode: 'tutup_harian' });
          SimStore.enqueueWa(s.no_wa, s.ortu, 'presensi_alfa', `[SMKN 1 Masbagik] ${s.nama} (${s.rombel}) tercatat ALFA hari ini.`);
          count++;
        }
      });
      SimStore.save();
      lastScanFeedback = { type: 'warning', title: `Tutup Harian Selesai (${count} siswa Alfa)`, detail: count > 0 ? 'Siswa belum hadir (non-PKL) ditandai Alfa & diantrekan ke WA Outbox.' : 'Seluruh siswa aktif sudah memiliki status kehadiran hari ini.' };
      Swal.fire({ toast: true, icon: 'info', title: `${count} siswa belum hadir ditandai Alfa & diantrekan ke WA Outbox.` });
      render();
    },
    processWa() {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      let c = 0;
      db.waOutbox.forEach((w) => { if (w.status === 'pending') { w.status = 'sent'; c++; } });
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: c > 0 ? `${c} antrean pesan WhatsApp berhasil dikirim (cron_wa).` : 'Semua antrean WA sudah berstatus terkirim.' });
      render();
    },
    verifyOrtu() {
      const db = SimStore.get();
      const nisn = document.getElementById('ortuNisn').value.trim();
      const dob = document.getElementById('ortuDob').value.trim();
      const s = db.siswas.find((x) => x.nisn === nisn && x.tgl_lahir === dob);
      if (!s) { Swal.fire({ icon: 'error', title: 'Verifikasi Gagal', text: 'NISN & Tanggal Lahir tidak cocok.' }); return; }
      verifiedOrtuSiswa = s;
      document.getElementById('ortuFormWrap').classList.remove('d-none');
      document.getElementById('ortuVerifiedBox').textContent = `✓ Terverifikasi: ${s.nama} (${s.rombel}) — NIS ${s.nis}`;
      Swal.fire({ toast: true, icon: 'success', title: `Identitas terverifikasi: ${s.nama}` });
    },
    submitOrtuIzin() {
      if (!verifiedOrtuSiswa) return;
      const db = SimStore.get();
      const jenis = document.getElementById('ortuJenis').value;
      const tgl = document.getElementById('ortuTgl').value;
      const alasan = document.getElementById('ortuAlasan').value.trim() || 'Sakit / Izin keluarga';
      db.izins.unshift({ id: Date.now(), id_siswa: verifiedOrtuSiswa.id, jenis, mulai: tgl, selesai: tgl, alasan, pengaju: verifiedOrtuSiswa.ortu, wa: verifiedOrtuSiswa.no_wa, status: 'pending', catatan: '' });
      SimStore.enqueueWa('081907100005', 'Wali Kelas', 'izin_ortu', `[Portal Izin] Pengajuan ${jenis} a.n ${verifiedOrtuSiswa.nama} menunggu validasi.`);
      SimStore.save();
      Swal.fire({ icon: 'success', title: 'Pengajuan Terkirim!', text: 'Masuk antrean Validasi Wali Kelas & WA Outbox.' });
      this.go('presensi_rekap', 'izin');
    },
    decideIzin(id, dec) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const iz = db.izins.find((x) => x.id === id);
      if (!iz || iz.status !== 'pending') return;
      iz.status = dec;
      iz.catatan = dec === 'disetujui' ? 'Disetujui Wali Kelas' : 'Ditolak Wali Kelas';
      if (dec === 'disetujui') {
        const ex = db.presensi.find((p) => p.id_siswa === iz.id_siswa && p.tanggal === iz.mulai);
        if (!ex) db.presensi.unshift({ id: Date.now(), id_siswa: iz.id_siswa, tanggal: iz.mulai, jam_masuk: '', jam_pulang: '', status: iz.jenis, metode: 'izin_ortu' });
      }
      SimStore.enqueueWa(iz.wa, iz.pengaju, 'izin_status', `[SMKN 1 Masbagik] Pengajuan ${iz.jenis} telah ${dec.toUpperCase()}.`);
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: 'Izin ' + dec + ' & WA konfirmasi diantrekan.' });
      render();
    },
    submitLapor() {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const sid = parseInt(document.getElementById('lpSiswa').value, 10);
      const mid = parseInt(document.getElementById('lpMaster').value, 10);
      const krono = document.getElementById('lpKrono').value.trim() || 'Dilaporkan melalui Portal Lapor Guru.';
      const m = db.masterPelanggaran.find((x) => x.id === mid);
      const s = db.siswas.find((x) => x.id === sid);
      const pelapor = db.rolesMeta[db.role]?.name || 'Guru';
      db.pelanggarans.unshift({ id: Date.now(), id_siswa: sid, id_master: mid, tanggal: SimStore.today, kategori: m.kategori, poin: m.poin, nama_plg: m.nama, kronologi: krono, pelapor, status: 'pending', catatan_audit: '' });
      if (m.kategori === 'Berat') {
        SimStore.enqueueWa('081907100004', 'WK, GW & Guru BK', 'bk_pelanggaran_berat', `[ALERT BERAT] ${s.nama} (${s.rombel}) dilaporkan "${m.nama}" oleh ${pelapor}.`);
      }
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: m.kategori === 'Berat' ? 'Laporan BERAT terkirim + WA otomatis ke WK, GW & BK!' : 'Laporan masuk antrean validasi.' });
      render();
    },
    validatePelanggaran(id, dec) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const p = db.pelanggarans.find((x) => x.id === id);
      if (!p || p.status !== 'pending') return;
      p.status = dec;
      p.catatan_audit = dec === 'valid' ? 'Diverifikasi & tercatat pada audit SPMI.' : 'Ditolak setelah klarifikasi.';
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: 'Keputusan validasi tersimpan (Audit SPMI tercatat).' });
      render();
    },
    openSuratPreview(sid, poin) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const s = db.siswas.find((x) => x.id === sid);
      if (!s) return;
      activeSuratData = { siswa: s, poin };
      const body = document.getElementById('demoSuratBody');
      if (body) {
        body.innerHTML = `
          <div class="p-4 rounded-4" style="background:#FFFFFF;color:#0F172A;font-size:0.84rem;line-height:1.55">
            <div class="text-center pb-2 mb-3" style="border-bottom:2px solid #0F172A">
              <div style="font-size:0.72rem;font-weight:700">PEMERINTAH PROVINSI NUSA TENGGARA BARAT</div>
              <div style="font-size:1.05rem;font-weight:800">SMK NEGERI 1 MASBAGIK</div>
              <div style="font-size:0.7rem;color:#475569">Jl. Raya Masbagik, Lombok Timur, NTB &bull; Layanan Bimbingan Konseling</div>
            </div>
            <div class="d-flex justify-content-between mb-2" style="font-size:0.78rem">
              <span>Nomor: <strong>421.5/108/BK-SMKN1/2026</strong></span>
              <span>Masbagik, ${esc(SimStore.today)}</span>
            </div>
            <p class="mb-2">Yth. Bapak/Ibu Orang Tua/Wali dari <strong>${esc(s.nama)}</strong> (${esc(s.rombel)}),</p>
            <p class="mb-2">Sehubungan dengan akumulasi poin pelanggaran ananda yang telah mencapai <strong style="color:#E11D48">${poin} Poin Valid</strong>, kami mengharap kehadiran Bapak/Ibu untuk pembinaan bersama pada:</p>
            <div class="p-3 rounded-3 mb-2 font-mono-code" style="background:#F8FAFC;border:1px solid #CBD5E1;color:#0F172A">
              Hari/Tanggal : Senin, 4 Januari 2027<br>
              Pukul        : 09:00 WITA<br>
              Tempat       : Ruang BK SMKN 1 Masbagik
            </div>
            <div class="small" style="color:#475569">Tembusan WA otomatis: Orang Tua (${esc(s.ortu)} — ${esc(s.no_wa)}), Wali Kelas &amp; Guru Wali (${esc(s.guru_wali)}).</div>
          </div>
        `;
      }
      const modalEl = document.getElementById('demoSuratModal');
      if (modalEl && window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    },
    confirmSendSurat() {
      if (!activeSuratData) return;
      const db = SimStore.get();
      const { siswa: s, poin } = activeSuratData;
      db.surats.push({ id: Date.now(), id_siswa: s.id, tanggal: SimStore.today, poin });
      SimStore.enqueueWa(s.no_wa, s.ortu, 'bk_surat_panggilan', `[SMKN 1 Masbagik] Surat Panggilan Pembinaan diterbitkan a.n ${s.nama} (${poin} poin valid).`);
      SimStore.save();
      const modalEl = document.getElementById('demoSuratModal');
      if (modalEl && window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
      }
      Swal.fire({ toast: true, icon: 'success', title: `Surat Panggilan a.n ${s.nama} diterbitkan & WA masuk antrean!` });
      render();
    },
    addPrestasiPrompt() {
      this.createEntity('prestasi');
    },
    importSampleCsv() {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      if (db.siswas.some((s) => s.nis === '2026091')) {
        Swal.fire({ toast: true, icon: 'info', title: 'Contoh data CSV Dapodik sudah diimpor sebelumnya.' });
        return;
      }
      db.siswas.push({ id: Date.now(), nis: '2026091', nisn: '0091000091', nama: 'Lalu Hendra Saputra (CSV)', jk: 'L', tgl_lahir: '2009-05-11', id_rombel: 1, rombel: 'XI TKJ 1', jurusan: 'Teknik Komputer & Jaringan', guru_wali: 'Satriawan, S.Kom.', id_guru_wali: 5, ortu: 'H. Saputra', no_wa: '081907200091', pkl: false });
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: 'Import CSV Dapodik sukses: 1 baris valid masuk!' });
      render();
    },
    addSiswaPrompt() {
      this.createEntity('siswa');
    },
    previewCard(type, id) {
      const db = SimStore.get();
      let card = null;
      if (type === 'guru') {
        const g = db.gurus.find((x) => x.id === id) || db.gurus[0];
        if (!g) return;
        card = {
          theme: g.jenis === 'Staf' ? 'cr80-staf' : 'cr80-guru',
          badge: g.jenis === 'Staf' ? 'KARTU STAF' : 'KARTU PENDIDIK',
          nama: g.nama,
          l1: 'NIP: ' + g.nip,
          l2: 'Status: ' + g.jenis,
          l3: g.jabatan,
          code: g.nip,
          initials: g.nama.split(/\s+/).slice(0, 2).map((w) => w[0]).join('').toUpperCase(),
        };
      } else {
        const s = db.siswas.find((x) => x.id === id) || db.siswas[0];
        if (!s) return;
        card = {
          theme: 'cr80-siswa',
          badge: 'KARTU PELAJAR',
          nama: s.nama,
          l1: 'NIS: ' + s.nis + ' / ' + s.nisn,
          l2: 'Kelas: ' + s.rombel,
          l3: s.jurusan,
          code: s.nis,
          initials: s.nama.split(/\s+/).slice(0, 2).map((w) => w[0]).join('').toUpperCase(),
        };
      }
      activeCardData = card;
      this.flipCard('front');
      const modalEl = document.getElementById('demoCardModal');
      if (modalEl && window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    },
    flipCard(side) {
      if (!activeCardData) return;
      const c = activeCardData;
      const isBack = side === 'back';
      const btnF = document.getElementById('demoCardBtnFront');
      const btnB = document.getElementById('demoCardBtnBack');
      if (btnF && btnB) {
        btnF.className = 'btn-sim btn-sim-sm ' + (!isBack ? 'btn-sim-primary' : 'btn-sim-outline');
        btnB.className = 'btn-sim btn-sim-sm ' + (isBack ? 'btn-sim-primary' : 'btn-sim-outline');
      }
      const box = document.getElementById('demoCardBody');
      if (!box) return;
      if (!isBack) {
        box.innerHTML = `
          <div class="cr80-card">
            <div class="cr80-header ${c.theme}">
              <div style="display:flex;align-items:center;gap:5px"><img src="assets/img/logo-smkn1-masbagik.png" alt="Logo" style="width:16px;height:16px;background:#fff;border-radius:3px;padding:1px"><span style="font-size:8pt;font-weight:800">SMK NEGERI 1 MASBAGIK</span></div>
              <span style="font-size:6pt;font-weight:700;background:rgba(255,255,255,0.22);padding:2px 6px;border-radius:99px">${esc(c.badge)}</span>
            </div>
            <div style="padding:2.5mm 3mm;display:flex;align-items:center;gap:2.5mm;flex:1">
              <div style="width:14mm;height:19mm;border-radius:2mm;background:#eef2ff;border:0.3mm solid #c7d2fe;display:flex;align-items:center;justify-content:center;font-size:9pt;color:#4f46e5;font-weight:800;flex-shrink:0">${esc(c.initials)}</div>
              <div style="flex:1;min-width:0;line-height:1.28">
                <div style="font-size:8.2pt;font-weight:800;color:#0f172a;text-transform:uppercase">${esc(c.nama)}</div>
                <div style="font-size:6.4pt;color:#475569;font-family:monospace">${esc(c.l1)}</div>
                <div style="font-size:6.6pt;color:#334155;font-weight:600">${esc(c.l2)}</div>
                <div style="font-size:6.2pt;color:#64748b">${esc(c.l3)}</div>
              </div>
              <div id="modalCardQr"></div>
            </div>
            <div style="padding:1.2mm 3mm 1.8mm;border-top:0.25mm solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;background:#f8fafc">
              <div id="modalCardBc" style="width:45mm"></div>
              <div style="text-align:right;font-size:5.8pt;color:#64748b;line-height:1.2"><div style="font-weight:700;color:#334155">TA 2026/2027</div><div>Berlaku Aktif</div></div>
            </div>
          </div>
        `;
        JsBarcode(document.getElementById('modalCardBc'), c.code, { height: 18, fontSize: 8 });
        new QRCode(document.getElementById('modalCardQr'), { text: c.code, width: 46 });
      } else {
        box.innerHTML = `
          <div class="cr80-card">
            <div class="cr80-header ${c.theme}">
              <span style="font-size:7pt;font-weight:800">KETENTUAN PENGGUNAAN KARTU</span>
              <span style="font-size:6.5pt;font-family:monospace">${esc(c.code)}</span>
            </div>
            <div style="padding:3mm 3.5mm;font-size:6.7pt;color:#334155;line-height:1.5;flex:1">
              1. Identitas resmi warga SMKN 1 Masbagik.<br>
              2. Wajib digunakan untuk E-Presensi, E-BK, Bengkel &amp; Perpustakaan.<br>
              3. Dilarang memindahtangankan kepada pihak lain.<br>
              4. Jika menemukan, mohon kembalikan ke Kantor SMKN 1 Masbagik.
            </div>
            <div style="padding:2mm 3.5mm;border-top:0.25mm solid #e2e8f0;display:flex;justify-content:space-between;align-items:flex-end;font-size:6pt;color:#64748b;background:#f8fafc">
              <div>Jl. Raya Masbagik<br>Lombok Timur, NTB</div>
              <div style="text-align:right">Kepala Sekolah<br><strong style="color:#0f172a">Makbuludin, S.Pd., M.Pd.</strong></div>
            </div>
          </div>
        `;
      }
    },
    appendScanCode(code) {
      const el = document.getElementById('srpItems');
      if (!el) return;
      const arr = el.value.split(/[\s,;]+/).filter(Boolean);
      if (!arr.includes(code)) arr.push(code);
      el.value = arr.join(', ');
      Swal.fire({ toast: true, icon: 'info', title: `Barcode ${code} ditambahkan ke daftar scan.` });
    },
    borrowAset(mode) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const nis = document.getElementById('srpCitizen').value.trim();
      const codes = document.getElementById('srpItems').value.split(/[\s,;]+/).filter(Boolean);
      const s = db.siswas.find((x) => x.nis === nis || x.nisn === nis);
      const g = !s ? db.gurus.find((x) => x.nip === nis) : null;
      if (!s && !g) { Swal.fire({ toast: true, icon: 'error', title: 'Kartu Warga ' + nis + ' tidak ditemukan.' }); return; }
      const picked = [];
      for (const c of codes) {
        const a = db.asets.find((x) => x.kode === c && x.stok_tersedia > 0 && x.jenis === mode);
        if (a) { a.stok_tersedia--; picked.push({ kode: a.kode, nama: a.nama, status: 'dipinjam', kondisi: '' }); }
      }
      if (!picked.length) { Swal.fire({ toast: true, icon: 'error', title: 'Kode barcode tidak valid untuk unit ini atau stok habis.' }); return; }
      const borrowerLabel = s ? `${s.nama} (${s.rombel})` : `${g.nama} (${g.jabatan})`;
      const borrowerCode = s ? s.nis : g.nip;
      db.sirkulasis.unshift({ id: Date.now(), kode_trx: 'CIR-' + String(Date.now()).slice(-6), jenis: mode, peminjam: borrowerLabel, nis: borrowerCode, items: picked, batas: SimStore.today + ' 15:00', status: 'dipinjam' });
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: `Peminjaman double-scan (${picked.length} item) tersimpan!` });
      render();
    },
    returnAset(id, kondisi) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const trx = db.sirkulasis.find((x) => x.id === id);
      if (!trx || trx.status === 'selesai') return;
      trx.status = 'selesai';
      trx.items.forEach((it) => {
        it.status = 'kembali';
        it.kondisi = kondisi;
        const a = db.asets.find((x) => x.kode === it.kode);
        if (a && kondisi === 'Baik') a.stok_tersedia = Math.min(a.stok_total, a.stok_tersedia + 1);
        if (a && kondisi !== 'Baik') db.maintenances.push({ id: Date.now(), kode: it.kode, kondisi });
      });
      SimStore.save();
      Swal.fire({ toast: true, icon: kondisi === 'Baik' ? 'success' : 'warning', title: kondisi === 'Baik' ? 'Dikembalikan kondisi Baik — stok pulih.' : 'Kondisi Rusak Ringan — otomatis masuk Log Maintenance!' });
      render();
    },
    previewStickers(mode) {
      const db = SimStore.get();
      const isPerpus = mode === 'perpus';
      const items = db.asets.filter((a) => isPerpus ? a.jenis === 'perpus' : a.jenis === 'sarpras');
      const titleEl = document.getElementById('demoStickerTitle');
      const bodyEl = document.getElementById('demoStickerBody');
      if (titleEl) titleEl.textContent = `Stiker Barcode ${isPerpus ? 'Katalog Buku' : 'Aset Bengkel'} (${items.length} Item)`;
      if (bodyEl) {
        bodyEl.innerHTML = `
          <div class="row g-3">
            ${items.map((it) => `
              <div class="col-sm-6">
                <div class="p-3 rounded-3 text-center" style="background:#FFFFFF;color:#0F172A;border:1px dashed #94A3B8">
                  <div style="font-size:0.66rem;font-weight:800;letter-spacing:0.04em;color:#1E3A5F">SMKN 1 MASBAGIK &bull; ${esc(it.unit)}</div>
                  <div class="fw-bold small my-1">${esc(it.nama)}</div>
                  <div class="sticker-bc mx-auto" data-code="${esc(it.kode)}" style="max-width:210px"></div>
                  <div style="font-size:0.68rem;color:#64748B">Lokasi: ${esc(it.rak)}</div>
                </div>
              </div>
            `).join('')}
          </div>
        `;
        bodyEl.querySelectorAll('.sticker-bc').forEach((el) => JsBarcode(el, el.dataset.code, { height: 28, fontSize: 10 }));
      }
      const modalEl = document.getElementById('demoStickerModal');
      if (modalEl && window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    },
    assignInval(jid) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const j = db.jadwals.find((x) => x.id === jid);
      if (!j) return;
      j.inval = 'Rina Kartika, S.Pd.';
      SimStore.enqueueWa('081907100008', 'Rina Kartika, S.Pd.', 'siakad_inval', `[Inval SIAKAD] Anda ditugaskan menggantikan ${j.mapel} di ${j.rombel}.`);
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: 'Guru inval ditugaskan + WA notifikasi masuk antrean.' });
      render();
    },
    submitJurnal() {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const jid = parseInt(document.getElementById('jrJadwal').value, 10);
      const materi = document.getElementById('jrMateri').value.trim();
      const bolos = document.getElementById('jrBolosChk').checked;
      const j = db.jadwals.find((x) => x.id === jid);
      if (!j) { Swal.fire({ toast: true, icon: 'error', title: 'Pilih jadwal mengajar terlebih dahulu.' }); return; }
      db.jurnals.unshift({ id: Date.now(), id_jadwal: jid, tanggal: SimStore.today, rombel: j.rombel, mapel: j.mapel, guru: j.guru, materi: materi || 'Pembelajaran sesuai ATP.' });
      if (bolos) {
        db.pelanggarans.unshift({ id: Date.now(), id_siswa: 2, id_master: 2, tanggal: SimStore.today, kategori: 'Sedang', poin: 15, nama_plg: 'Bolos jam pelajaran (tercatat gerbang)', kronologi: `Deteksi Bolos Jam pada ${j.mapel} (${j.rombel}). Hadir gerbang 07:19.`, pelapor: j.guru, status: 'pending', catatan_audit: '' });
      }
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: bolos ? 'Jurnal disimpan + 1 siswa Bolos Jam dikirim ke antrean E-BK!' : 'Jurnal mengajar tersimpan!' });
      this.go('siakad', 'monitoring');
    },
    validatePerangkat(id, st) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const p = db.perangkats.find((x) => x.id === id);
      if (!p) return;
      p.status = st;
      if (st === 'revisi') SimStore.enqueueWa('081907100007', p.guru, 'siakad_revisi', `[SIAKAD] Perangkat ajar "${p.judul}" memerlukan revisi Waka Kurikulum.`);
      SimStore.save();
      Swal.fire({ toast: true, icon: st === 'disetujui' ? 'success' : 'warning', title: st === 'disetujui' ? 'Perangkat ajar disetujui → KPI SPMI K1 terupdate!' : 'Permintaan revisi + WA terkirim.' });
      render();
    },
    testAddJadwal() {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const st = parseInt(document.getElementById('jdStart').value, 10);
      const en = parseInt(document.getElementById('jdEnd').value, 10);
      const rg = document.getElementById('jdRuang').value.trim();
      const conflict = db.jadwals.find((j) => j.ruang.toLowerCase() === rg.toLowerCase() && j.jam_mulai <= en && j.jam_selesai >= st);
      if (conflict) {
        Swal.fire({ icon: 'error', title: 'Bentrok Ruang / Bengkel Terdeteksi!', text: `${rg} sudah dipakai ${conflict.rombel} (${conflict.mapel}) pada jam ke-${conflict.jam_mulai}–${conflict.jam_selesai}.` });
        return;
      }
      db.jadwals.push({ id: Date.now(), hari: 'Senin', jam_mulai: st, jam_selesai: en, id_rombel: 2, rombel: 'XI RPL 1', mapel: 'Proyek Kreatif SMK', guru: 'Ahmad Hidayat, S.Kom.', ruang: rg, inval: '' });
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: 'Jadwal lolos cek anti-bentrok & tersimpan!' });
      render();
    },
    togglePklTkj() {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const nowPkl = !db.siswas.find((s) => s.id_rombel === 1)?.pkl;
      db.siswas.forEach((s) => { if (s.id_rombel === 1) s.pkl = nowPkl; });
      SimStore.save();
      Swal.fire({ toast: true, icon: 'info', title: nowPkl ? 'XI TKJ 1 diset PKL (XI RPL 1 tetap aktif normal).' : 'Status PKL XI TKJ 1 dinonaktifkan.' });
      render();
    },
    drillSpmi(key) {
      const map = { siakad: ['siakad','monitoring','Membuka bukti SIAKAD...'], sarpras: ['sarpras','','Membuka bukti Sarpras Bengkel...'], dokumen: ['spmi','','Menampilkan dokumen kebijakan SPMI...'], presensi: ['presensi_rekap','rekap','Membuka bukti E-Presensi...'], bk: ['bk','validasi','Membuka bukti Validasi E-BK...'], prestasi: ['bk','prestasi','Membuka bukti Prestasi Siswa...'] };
      const [p, s, msg] = map[key] || ['portal','','Membuka bukti transaksi...'];
      showLoader(msg, () => {
        currentPage = p;
        currentSub = s;
        render();
        window.scrollTo({ top: 0 });
      }, 340);
    },
    approveRtl(id) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      const r = db.spmiRtls.find((x) => x.id === id);
      if (r) r.disahkan = true;
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: 'RTL & Peningkatan Mutu disahkan Kepala Sekolah!' });
      render();
    },
    openFormModal(spec) {
      if (!spec) return;
      this._activeEditSpec = spec;
      const titleEl = document.getElementById('demoEditTitle');
      const bodyEl = document.getElementById('demoEditBody');
      titleEl.textContent = spec.title;
      bodyEl.innerHTML = '';

      spec.fields.forEach((f) => {
        const wrap = document.createElement('div');
        wrap.className = 'mb-3';
        const lbl = document.createElement('label');
        lbl.className = 'form-label';
        lbl.textContent = f.label;
        wrap.appendChild(lbl);

        let inp;
        if (f.type === 'select') {
          inp = document.createElement('select');
          inp.className = 'form-select';
          (f.options || []).forEach(([val, text]) => {
            const opt = document.createElement('option');
            opt.value = val;
            opt.textContent = text;
            if (String(val) === String(f.value)) opt.selected = true;
            inp.appendChild(opt);
          });
        } else if (f.type === 'textarea') {
          inp = document.createElement('textarea');
          inp.className = 'form-control';
          inp.rows = 3;
          inp.value = f.value ?? '';
        } else {
          inp = document.createElement('input');
          inp.type = f.type || 'text';
          inp.className = 'form-control';
          inp.value = f.value ?? '';
        }
        inp.name = f.name;
        if (f.required) inp.required = true;
        wrap.appendChild(inp);
        bodyEl.appendChild(wrap);
      });

      const modalEl = document.getElementById('demoEditModal');
      if (modalEl && window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    },
    createEntity(type) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): tambah data dinonaktifkan.' }); return; }
      const meta = db.rolesMeta[db.role] || db.rolesMeta.admin;

      const creators = {
        siswa: () => ({
          title: 'Tambah Siswa Baru',
          fields: [
            { name: 'nis', label: 'NIS (Kode Scan)', value: '2026' + String(db.siswas.length + 10).padStart(3, '0'), required: true },
            { name: 'nisn', label: 'NISN', value: '0091000' + String(db.siswas.length + 10).padStart(3, '0'), required: true },
            { name: 'nama', label: 'Nama Lengkap', value: '', required: true },
            { name: 'jk', label: 'Jenis Kelamin', type: 'select', value: 'L', options: [['L', 'Laki-laki'], ['P', 'Perempuan']] },
            { name: 'id_rombel', label: 'Rombel', type: 'select', value: String(db.rombels[0]?.id || 1), options: db.rombels.map((r) => [String(r.id), r.nama]) },
            { name: 'guru_wali', label: 'Guru Wali', type: 'select', value: db.gurus[4]?.nama || '', options: db.gurus.filter((g) => g.jenis === 'Guru').map((g) => [g.nama, g.nama]) },
            { name: 'no_wa', label: 'No. WA Orang Tua', value: '081907200099' },
          ],
          apply: (v) => {
            const rb = db.rombels.find((r) => String(r.id) === v.id_rombel) || db.rombels[0];
            const gw = db.gurus.find((g) => g.nama === v.guru_wali);
            db.siswas.unshift({
              id: Date.now(), nis: v.nis.trim(), nisn: v.nisn.trim(), nama: v.nama.trim(), jk: v.jk,
              tgl_lahir: '2009-07-15', id_rombel: rb.id, rombel: rb.nama, jurusan: rb.jurusan,
              guru_wali: v.guru_wali, id_guru_wali: gw ? gw.id : 5, ortu: 'Orang Tua ' + v.nama.trim().split(' ')[0], no_wa: v.no_wa.trim(), pkl: false,
            });
          },
        }),
        guru: () => ({
          title: 'Tambah Guru / Staf Baru',
          fields: [
            { name: 'nip', label: 'NIP / ID Pegawai', value: '199601012025011001', required: true },
            { name: 'nama', label: 'Nama Lengkap & Gelar', value: '', required: true },
            { name: 'jenis', label: 'Kategori', type: 'select', value: 'Guru', options: [['Guru', 'Guru (Emerald)'], ['Staf', 'Staf (Slate)']] },
            { name: 'jabatan', label: 'Jabatan / Tugas', value: 'Guru Produktif', required: true },
            { name: 'no_wa', label: 'No. WhatsApp', value: '081907100099' },
          ],
          apply: (v) => {
            db.gurus.unshift({ id: Date.now(), nip: v.nip.trim(), nama: v.nama.trim(), jenis: v.jenis, jabatan: v.jabatan.trim(), no_wa: v.no_wa.trim() });
          },
        }),
        rombel: () => ({
          title: 'Tambah Rombel & Wali Kelas Baru',
          fields: [
            { name: 'nama', label: 'Nama Rombel', value: 'XII TKJ 1', required: true },
            { name: 'tingkat', label: 'Tingkat', type: 'select', value: 'XII', options: [['X', 'Kelas X'], ['XI', 'Kelas XI'], ['XII', 'Kelas XII']] },
            { name: 'jurusan', label: 'Jurusan', value: 'Teknik Komputer & Jaringan', required: true },
            { name: 'wali', label: 'Wali Kelas', type: 'select', value: db.gurus[4]?.nama || '', options: db.gurus.filter((g) => g.jenis === 'Guru').map((g) => [g.nama, g.nama]) },
          ],
          apply: (v) => {
            db.rombels.push({ id: Date.now(), nama: v.nama.trim(), tingkat: v.tingkat, jurusan: v.jurusan.trim(), wali: v.wali });
          },
        }),
        konseling: () => ({
          title: 'Catat Sesi Konseling Privat BK',
          fields: [
            { name: 'id_siswa', label: 'Siswa', type: 'select', value: String(db.siswas[0]?.id || 1), options: db.siswas.map((s) => [String(s.id), `${s.nama} (${s.rombel})`]) },
            { name: 'tanggal', label: 'Tanggal', type: 'date', value: SimStore.today, required: true },
            { name: 'topik', label: 'Topik Konseling', value: '', required: true },
            { name: 'catatan_privat', label: 'Catatan Psikologis Privat (Hanya BK)', type: 'textarea', value: '', required: true },
            { name: 'tindak_lanjut', label: 'Tindak Lanjut', type: 'textarea', value: '' },
          ],
          apply: (v) => {
            db.konselings.unshift({ id: Date.now(), id_siswa: parseInt(v.id_siswa, 10), tanggal: v.tanggal || SimStore.today, topik: v.topik.trim(), catatan_privat: v.catatan_privat.trim(), tindak_lanjut: v.tindak_lanjut.trim() });
          },
        }),
        prestasi: () => ({
          title: 'Tambah Prestasi & Piagam Siswa',
          fields: [
            { name: 'id_siswa', label: 'Siswa', type: 'select', value: String(db.siswas[0]?.id || 1), options: db.siswas.map((s) => [String(s.id), `${s.nama} (${s.rombel})`]) },
            { name: 'nama', label: 'Nama Lomba / Prestasi', value: '', required: true },
            { name: 'tingkat', label: 'Tingkat', type: 'select', value: 'Provinsi', options: ['Sekolah', 'Kabupaten', 'Provinsi', 'Nasional'].map((x) => [x, x]) },
            { name: 'peringkat', label: 'Peringkat', value: 'Juara 1', required: true },
            { name: 'poin', label: 'Poin Apresiasi', type: 'number', value: '40', required: true },
          ],
          apply: (v) => {
            db.prestasis.unshift({ id: Date.now(), id_siswa: parseInt(v.id_siswa, 10), nama: v.nama.trim(), tingkat: v.tingkat, peringkat: v.peringkat.trim(), poin: Math.max(0, parseInt(v.poin, 10) || 20), tanggal: SimStore.today });
          },
        }),
        aset_sarpras: () => ({
          title: 'Tambah Aset Bengkel / Sarpras',
          fields: [
            { name: 'kode', label: 'Kode Barcode', value: 'INV-TKJ-0' + (db.asets.length + 30), required: true },
            { name: 'nama', label: 'Nama Alat / Aset', value: '', required: true },
            { name: 'unit', label: 'Unit Bengkel', value: 'Bengkel TKJ', required: true },
            { name: 'stok_total', label: 'Jumlah Stok', type: 'number', value: '5', required: true },
            { name: 'rak', label: 'Lokasi Rak / Lemari', value: 'Rak Lab TKJ B1' },
          ],
          apply: (v) => {
            const st = Math.max(1, parseInt(v.stok_total, 10) || 1);
            db.asets.unshift({ id: Date.now(), jenis: 'sarpras', kode: v.kode.trim().toUpperCase(), nama: v.nama.trim(), unit: v.unit.trim(), stok_total: st, stok_tersedia: st, rak: v.rak.trim() });
          },
        }),
        aset_perpus: () => ({
          title: 'Tambah Katalog Buku Perpustakaan',
          fields: [
            { name: 'kode', label: 'Kode Barcode Buku', value: 'BUKU-0' + (db.asets.length + 500), required: true },
            { name: 'nama', label: 'Judul Buku', value: '', required: true },
            { name: 'stok_total', label: 'Jumlah Eksemplar', type: 'number', value: '10', required: true },
            { name: 'rak', label: 'Lokasi Rak', value: 'Rak 006 Produktif' },
          ],
          apply: (v) => {
            const st = Math.max(1, parseInt(v.stok_total, 10) || 1);
            db.asets.unshift({ id: Date.now(), jenis: 'perpus', unit: 'Perpustakaan', kode: v.kode.trim().toUpperCase(), nama: v.nama.trim(), stok_total: st, stok_tersedia: st, rak: v.rak.trim() });
          },
        }),
        perangkat: () => ({
          title: 'Unggah Perangkat Ajar Baru',
          fields: [
            { name: 'jenis', label: 'Jenis Dokumen', type: 'select', value: 'Modul Ajar', options: ['Modul Ajar', 'CP', 'ATP', 'Prota', 'Promes'].map((x) => [x, x]) },
            { name: 'mapel', label: 'Kode / Mata Pelajaran', value: 'RPL-PWB', required: true },
            { name: 'judul', label: 'Judul Perangkat Ajar', value: '', required: true },
          ],
          apply: (v) => {
            db.perangkats.unshift({ id: Date.now(), guru: meta.guruName || meta.name, jenis: v.jenis, mapel: v.mapel.trim(), judul: v.judul.trim(), status: 'pending', catatan: '' });
          },
        }),
        supervisi: () => ({
          title: 'Catat Supervisi Akademik Baru',
          fields: [
            { name: 'guru', label: 'Guru Disupervisi', type: 'select', value: db.gurus[4]?.nama || '', options: db.gurus.filter((g) => g.jenis === 'Guru').map((g) => [g.nama, g.nama]) },
            { name: 'rombel', label: 'Kelas', type: 'select', value: db.rombels[0]?.nama || 'XI TKJ 1', options: db.rombels.map((r) => [r.nama, r.nama]) },
            { name: 'mapel', label: 'Mata Pelajaran', value: 'Administrasi Infrastruktur Jaringan', required: true },
            { name: 'skor', label: 'Skor Akhir (0–100)', type: 'number', value: '88', required: true },
            { name: 'rekomendasi', label: 'Rekomendasi Pembinaan', type: 'textarea', value: 'Tingkatkan diferensiasi asesmen praktik.', required: true },
          ],
          apply: (v) => {
            const sk = Math.max(0, Math.min(100, parseFloat(v.skor) || 85));
            db.supervisis.unshift({ id: Date.now(), tanggal: SimStore.today, guru: v.guru, mapel: v.mapel.trim(), rombel: v.rombel, skor: sk, predikat: sk >= 90 ? 'Amat Baik' : (sk >= 78 ? 'Baik' : 'Cukup'), rekomendasi: v.rekomendasi.trim() });
          },
        }),
        dokumen: () => ({
          title: 'Tambah Dokumen Kebijakan SPMI',
          fields: [
            { name: 'kategori', label: 'Kategori', type: 'select', value: 'SOP', options: ['KSP', 'SK', 'SOP', 'Lainnya'].map((x) => [x, x]) },
            { name: 'nomor', label: 'Nomor Dokumen', value: 'SOP-MUTU-0' + (db.spmiDokumens.length + 1) + '/2026', required: true },
            { name: 'judul', label: 'Judul Dokumen', value: '', required: true },
          ],
          apply: (v) => {
            db.spmiDokumens.unshift({ id: Date.now(), kategori: v.kategori, nomor: v.nomor.trim(), judul: v.judul.trim(), status: 'disahkan' });
          },
        }),
        rtl: () => ({
          title: 'Tambah Temuan AMI & RTL SPMI',
          fields: [
            { name: 'kode', label: 'Kode Indikator', value: 'K1.01', required: true },
            { name: 'indikator', label: 'Nama Indikator', value: 'Kualitas Pembelajaran & KBM', required: true },
            { name: 'temuan', label: 'Temuan Audit', type: 'textarea', value: '', required: true },
            { name: 'rtl', label: 'Rencana Tindak Lanjut (RTL)', type: 'textarea', value: '', required: true },
            { name: 'pic', label: 'PIC Penanggung Jawab', value: meta.name, required: true },
            { name: 'tenggat', label: 'Tenggat', type: 'date', value: '2027-01-20', required: true },
          ],
          apply: (v) => {
            db.spmiRtls.unshift({ id: Date.now(), kode: v.kode.trim(), indikator: v.indikator.trim(), temuan: v.temuan.trim(), rtl: v.rtl.trim(), pic: v.pic.trim(), tenggat: v.tenggat, disahkan: false });
          },
        }),
      };

      const spec = creators[type] ? creators[type]() : null;
      this.openFormModal(spec);
    },
    editEntity(type, id) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): edit dinonaktifkan.' }); return; }
      if (type === 'konseling' && db.role !== 'bk') { Swal.fire({ icon: 'error', title: '403 Privat BK', text: 'Hanya Guru BK yang dapat mengubah catatan konseling.' }); return; }

      const specs = {
        siswa: () => {
          const item = db.siswas.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Data Siswa',
            fields: [
              { name: 'nis', label: 'NIS (Kode Scan)', value: item.nis },
              { name: 'nisn', label: 'NISN', value: item.nisn },
              { name: 'nama', label: 'Nama Lengkap', value: item.nama },
              { name: 'id_rombel', label: 'Rombel', type: 'select', value: String(item.id_rombel), options: db.rombels.map((r) => [String(r.id), r.nama]) },
              { name: 'guru_wali', label: 'Guru Wali', type: 'select', value: item.guru_wali, options: db.gurus.filter((g) => g.jenis === 'Guru').map((g) => [g.nama, g.nama]) },
              { name: 'no_wa', label: 'No. WA Orang Tua', value: item.no_wa },
            ],
            apply: (v) => {
              item.nis = v.nis.trim() || item.nis;
              item.nisn = v.nisn.trim() || item.nisn;
              item.nama = v.nama.trim() || item.nama;
              const rb = db.rombels.find((r) => String(r.id) === v.id_rombel);
              if (rb) { item.id_rombel = rb.id; item.rombel = rb.nama; item.jurusan = rb.jurusan; }
              item.guru_wali = v.guru_wali;
              const gw = db.gurus.find((g) => g.nama === v.guru_wali);
              if (gw) item.id_guru_wali = gw.id;
              item.no_wa = v.no_wa.trim();
            },
          };
        },
        guru: () => {
          const item = db.gurus.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Data Guru / Staf',
            fields: [
              { name: 'nip', label: 'NIP / ID Pegawai', value: item.nip },
              { name: 'nama', label: 'Nama Lengkap & Gelar', value: item.nama },
              { name: 'jenis', label: 'Kategori', type: 'select', value: item.jenis, options: [['Guru', 'Guru (Emerald)'], ['Staf', 'Staf (Slate)']] },
              { name: 'jabatan', label: 'Jabatan / Tugas', value: item.jabatan },
              { name: 'no_wa', label: 'No. WhatsApp', value: item.no_wa },
            ],
            apply: (v) => {
              item.nip = v.nip.trim() || item.nip;
              item.nama = v.nama.trim() || item.nama;
              item.jenis = v.jenis;
              item.jabatan = v.jabatan.trim();
              item.no_wa = v.no_wa.trim();
            },
          };
        },
        rombel: () => {
          const item = db.rombels.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Rombel & Wali Kelas',
            fields: [
              { name: 'nama', label: 'Nama Rombel', value: item.nama },
              { name: 'tingkat', label: 'Tingkat', type: 'select', value: item.tingkat, options: [['X', 'Kelas X'], ['XI', 'Kelas XI'], ['XII', 'Kelas XII']] },
              { name: 'jurusan', label: 'Jurusan', value: item.jurusan },
              { name: 'wali', label: 'Wali Kelas', type: 'select', value: item.wali, options: db.gurus.filter((g) => g.jenis === 'Guru').map((g) => [g.nama, g.nama]) },
            ],
            apply: (v) => {
              const oldNama = item.nama;
              item.nama = v.nama.trim() || item.nama;
              item.tingkat = v.tingkat;
              item.jurusan = v.jurusan.trim() || item.jurusan;
              item.wali = v.wali;
              db.siswas.forEach((s) => { if (s.id_rombel === item.id || s.rombel === oldNama) { s.rombel = item.nama; s.jurusan = item.jurusan; } });
            },
          };
        },
        presensi: () => {
          const item = db.presensi.find((x) => x.id === id);
          if (!item) return null;
          const s = db.siswas.find((x) => x.id === item.id_siswa) || {};
          return {
            title: 'Edit / Koreksi Presensi — ' + (s.nama || ''),
            fields: [
              { name: 'status', label: 'Status Kehadiran', type: 'select', value: item.status, options: ['Hadir', 'Terlambat', 'Sakit', 'Izin', 'Alfa'].map((x) => [x, x]) },
              { name: 'jam_masuk', label: 'Jam Masuk (HH:MM)', value: item.jam_masuk || '' },
              { name: 'jam_pulang', label: 'Jam Pulang (HH:MM)', value: item.jam_pulang || '' },
            ],
            apply: (v) => {
              item.status = v.status;
              item.jam_masuk = v.jam_masuk.trim();
              item.jam_pulang = v.jam_pulang.trim();
              item.metode = 'koreksi_manual';
            },
          };
        },
        pelanggaran: () => {
          const item = db.pelanggarans.find((x) => x.id === id);
          if (!item || item.status !== 'pending') return null;
          return {
            title: 'Edit Laporan Pelanggaran (Pending)',
            fields: [
              { name: 'id_master', label: 'Jenis Pelanggaran', type: 'select', value: String(item.id_master), options: db.masterPelanggaran.map((m) => [String(m.id), `[${m.kategori} • ${m.poin}] ${m.nama}`]) },
              { name: 'kronologi', label: 'Kronologi Objektif', type: 'textarea', value: item.kronologi },
            ],
            apply: (v) => {
              const m = db.masterPelanggaran.find((x) => String(x.id) === v.id_master);
              if (m) { item.id_master = m.id; item.kategori = m.kategori; item.poin = m.poin; item.nama_plg = m.nama; }
              item.kronologi = v.kronologi.trim() || item.kronologi;
            },
          };
        },
        konseling: () => {
          const item = db.konselings.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Sesi Konseling Privat BK',
            fields: [
              { name: 'tanggal', label: 'Tanggal', type: 'date', value: item.tanggal },
              { name: 'topik', label: 'Topik Konseling', value: item.topik },
              { name: 'catatan_privat', label: 'Catatan Psikologis Privat', type: 'textarea', value: item.catatan_privat },
              { name: 'tindak_lanjut', label: 'Tindak Lanjut', type: 'textarea', value: item.tindak_lanjut },
            ],
            apply: (v) => {
              item.tanggal = v.tanggal || item.tanggal;
              item.topik = v.topik.trim() || item.topik;
              item.catatan_privat = v.catatan_privat.trim() || item.catatan_privat;
              item.tindak_lanjut = v.tindak_lanjut.trim();
            },
          };
        },
        prestasi: () => {
          const item = db.prestasis.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Prestasi Siswa',
            fields: [
              { name: 'nama', label: 'Nama Lomba / Prestasi', value: item.nama },
              { name: 'tingkat', label: 'Tingkat', type: 'select', value: item.tingkat, options: ['Sekolah', 'Kabupaten', 'Provinsi', 'Nasional'].map((x) => [x, x]) },
              { name: 'peringkat', label: 'Peringkat', value: item.peringkat },
              { name: 'poin', label: 'Poin Apresiasi', type: 'number', value: String(item.poin) },
            ],
            apply: (v) => {
              item.nama = v.nama.trim() || item.nama;
              item.tingkat = v.tingkat;
              item.peringkat = v.peringkat.trim() || item.peringkat;
              item.poin = Math.max(0, parseInt(v.poin, 10) || item.poin);
            },
          };
        },
        aset: () => {
          const item = db.asets.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: item.jenis === 'perpus' ? 'Edit Katalog Buku' : 'Edit Aset Bengkel / Sarpras',
            fields: [
              { name: 'kode', label: 'Kode Barcode', value: item.kode },
              { name: 'nama', label: 'Nama Item / Judul Buku', value: item.nama },
              { name: 'unit', label: 'Unit', value: item.unit },
              { name: 'stok_total', label: 'Stok Total', type: 'number', value: String(item.stok_total) },
              { name: 'rak', label: 'Lokasi Rak / Lemari', value: item.rak },
            ],
            apply: (v) => {
              const newTot = Math.max(1, parseInt(v.stok_total, 10) || item.stok_total);
              const delta = newTot - item.stok_total;
              item.kode = v.kode.trim().toUpperCase() || item.kode;
              item.nama = v.nama.trim() || item.nama;
              item.unit = v.unit.trim() || item.unit;
              item.stok_total = newTot;
              item.stok_tersedia = Math.max(0, Math.min(newTot, item.stok_tersedia + delta));
              item.rak = v.rak.trim();
            },
          };
        },
        jadwal: () => {
          const item = db.jadwals.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Jadwal Pelajaran (Anti-Bentrok)',
            fields: [
              { name: 'jam_mulai', label: 'Jam Mulai', type: 'number', value: String(item.jam_mulai) },
              { name: 'jam_selesai', label: 'Jam Selesai', type: 'number', value: String(item.jam_selesai) },
              { name: 'mapel', label: 'Mata Pelajaran', value: item.mapel },
              { name: 'guru', label: 'Guru Pengampu', type: 'select', value: item.guru, options: db.gurus.filter((g) => g.jenis === 'Guru').map((g) => [g.nama, g.nama]) },
              { name: 'ruang', label: 'Ruang / Bengkel', value: item.ruang },
            ],
            apply: (v) => {
              const st = Math.max(1, parseInt(v.jam_mulai, 10) || item.jam_mulai);
              const en = Math.max(st, parseInt(v.jam_selesai, 10) || st);
              const rg = v.ruang.trim() || item.ruang;
              const conflict = db.jadwals.find((j) => j.id !== item.id && j.hari === item.hari && j.ruang.toLowerCase() === rg.toLowerCase() && j.jam_mulai <= en && j.jam_selesai >= st);
              if (conflict) {
                Swal.fire({ icon: 'error', title: 'Bentrok Ruang!', text: `${rg} sudah dipakai ${conflict.rombel} pada Jam ${conflict.jam_mulai}–${conflict.jam_selesai}.` });
                return false;
              }
              item.jam_mulai = st;
              item.jam_selesai = en;
              item.mapel = v.mapel.trim() || item.mapel;
              item.guru = v.guru;
              item.ruang = rg;
            },
          };
        },
        jurnal: () => {
          const item = db.jurnals.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Jurnal Mengajar',
            fields: [
              { name: 'tanggal', label: 'Tanggal', type: 'date', value: item.tanggal },
              { name: 'materi', label: 'Materi ATP / Praktikum', type: 'textarea', value: item.materi },
            ],
            apply: (v) => {
              item.tanggal = v.tanggal || item.tanggal;
              item.materi = v.materi.trim() || item.materi;
            },
          };
        },
        perangkat: () => {
          const item = db.perangkats.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Perangkat Ajar',
            fields: [
              { name: 'jenis', label: 'Jenis Dokumen', type: 'select', value: item.jenis, options: ['Modul Ajar', 'CP', 'ATP', 'Prota', 'Promes'].map((x) => [x, x]) },
              { name: 'judul', label: 'Judul Perangkat Ajar', value: item.judul },
              { name: 'catatan', label: 'Catatan', value: item.catatan || '' },
            ],
            apply: (v) => {
              item.jenis = v.jenis;
              item.judul = v.judul.trim() || item.judul;
              item.catatan = v.catatan.trim();
            },
          };
        },
        supervisi: () => {
          const item = db.supervisis.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Supervisi Akademik',
            fields: [
              { name: 'tanggal', label: 'Tanggal', type: 'date', value: item.tanggal },
              { name: 'skor', label: 'Skor Akhir (0–100)', type: 'number', value: String(item.skor) },
              { name: 'rekomendasi', label: 'Rekomendasi Pembinaan', type: 'textarea', value: item.rekomendasi },
            ],
            apply: (v) => {
              const sk = Math.max(0, Math.min(100, parseFloat(v.skor) || item.skor));
              item.tanggal = v.tanggal || item.tanggal;
              item.skor = sk;
              item.predikat = sk >= 90 ? 'Amat Baik' : (sk >= 78 ? 'Baik' : 'Cukup');
              item.rekomendasi = v.rekomendasi.trim() || item.rekomendasi;
            },
          };
        },
        dokumen: () => {
          const item = db.spmiDokumens.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Dokumen Kebijakan SPMI',
            fields: [
              { name: 'kategori', label: 'Kategori', type: 'select', value: item.kategori, options: ['KSP', 'SK', 'SOP', 'Lainnya'].map((x) => [x, x]) },
              { name: 'nomor', label: 'Nomor Dokumen', value: item.nomor },
              { name: 'judul', label: 'Judul Dokumen', value: item.judul },
            ],
            apply: (v) => {
              item.kategori = v.kategori;
              item.nomor = v.nomor.trim() || item.nomor;
              item.judul = v.judul.trim() || item.judul;
            },
          };
        },
        rtl: () => {
          const item = db.spmiRtls.find((x) => x.id === id);
          if (!item) return null;
          return {
            title: 'Edit Temuan AMI & RTL SPMI',
            fields: [
              { name: 'temuan', label: 'Temuan Audit', type: 'textarea', value: item.temuan },
              { name: 'rtl', label: 'Rencana Tindak Lanjut (RTL)', type: 'textarea', value: item.rtl },
              { name: 'pic', label: 'PIC Penanggung Jawab', value: item.pic },
              { name: 'tenggat', label: 'Tenggat', type: 'date', value: item.tenggat },
            ],
            apply: (v) => {
              item.temuan = v.temuan.trim() || item.temuan;
              item.rtl = v.rtl.trim() || item.rtl;
              item.pic = v.pic.trim() || item.pic;
              item.tenggat = v.tenggat || item.tenggat;
            },
          };
        },
      };

      const spec = specs[type] ? specs[type]() : null;
      if (!spec) return;
      this._activeEditSpec = spec;

      const titleEl = document.getElementById('demoEditTitle');
      const bodyEl = document.getElementById('demoEditBody');
      titleEl.textContent = spec.title;
      bodyEl.innerHTML = '';

      spec.fields.forEach((f) => {
        const wrap = document.createElement('div');
        wrap.className = 'mb-3';
        const lbl = document.createElement('label');
        lbl.className = 'form-label';
        lbl.textContent = f.label;
        wrap.appendChild(lbl);

        let inp;
        if (f.type === 'select') {
          inp = document.createElement('select');
          inp.className = 'form-select';
          (f.options || []).forEach(([val, text]) => {
            const opt = document.createElement('option');
            opt.value = val;
            opt.textContent = text;
            if (String(val) === String(f.value)) opt.selected = true;
            inp.appendChild(opt);
          });
        } else if (f.type === 'textarea') {
          inp = document.createElement('textarea');
          inp.className = 'form-control';
          inp.rows = 3;
          inp.value = f.value ?? '';
        } else {
          inp = document.createElement('input');
          inp.type = f.type || 'text';
          inp.className = 'form-control';
          inp.value = f.value ?? '';
        }
        inp.name = f.name;
        wrap.appendChild(inp);
        bodyEl.appendChild(wrap);
      });

      const modalEl = document.getElementById('demoEditModal');
      if (modalEl && window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    },
    saveEditEntity(event) {
      event.preventDefault();
      const spec = this._activeEditSpec;
      if (!spec) return;
      const fd = new FormData(event.target);
      const vals = {};
      fd.forEach((v, k) => { vals[k] = String(v); });
      const res = spec.apply(vals);
      if (res === false) return;
      SimStore.save();
      const modalEl = document.getElementById('demoEditModal');
      if (modalEl && window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
      }
      Swal.fire({ toast: true, icon: 'success', title: 'Perubahan data berhasil disimpan!' });
      render();
    },
  };

  global.SimDemo = SimDemo;

  document.addEventListener('DOMContentLoaded', function () {
    applyTheme(getTheme());
    updateWitaClocks();
    setInterval(updateWitaClocks, 1000);

    const toggleBtn = document.getElementById('simSidebarToggle');
    const backdrop = document.getElementById('simBackdrop');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        if (window.innerWidth < 992) document.body.classList.toggle('sim-drawer-open');
        else document.body.classList.toggle('sim-sidebar-collapsed');
      });
    }
    if (backdrop) backdrop.addEventListener('click', () => document.body.classList.remove('sim-drawer-open'));

    const isLoggedIn = sessionStorage.getItem('sim_demo_logged_in') === '1';
    if (isLoggedIn) {
      showAuthenticatedShell();
      render();
      showLoader('Menyiapkan Portal Ekosistem Glossy...', null, 380);
    } else {
      showLoginScreen();
      showLoader('Menyiapkan Portal SSO SMKN 1 Masbagik...', null, 440);
    }
  });
})(window);
