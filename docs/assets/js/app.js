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
        <div class="sim-glass-subcard p-2">
          <div class="fw-bold">E-Presensi &bull; ${pendWa} Antrean WA, ${pendIzin} Izin</div>
          <div class="text-muted" style="font-size:0.72rem">Pengajuan izin &amp; antrean WA siap diproses.</div>
        </div>
        <div class="sim-glass-subcard p-2">
          <div class="fw-bold">E-BK &bull; ${pendLapor} Laporan Menunggu Validasi</div>
          <div class="text-muted" style="font-size:0.72rem">Menunggu verifikasi berjenjang beraudit SPMI.</div>
        </div>
        <div class="sim-glass-subcard p-2">
          <div class="fw-bold">SIAKAD &bull; ${pendPrg} Perangkat Ajar Pending</div>
          <div class="text-muted" style="font-size:0.72rem">Modul Ajar &amp; ATP menunggu review Waka Kurikulum.</div>
        </div>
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

    // Scoped Sidebar Nav Items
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

    // 4-Column Quick App Switcher inside Sidebar (ONLY authorized apps)
    const quickWrap = document.getElementById('demoSidebarQuickWrap');
    const quickGrid = document.getElementById('demoSidebarQuickApps');
    const apps = SimStore.getAuthorizedApps(db.role);
    if (quickWrap) quickWrap.classList.toggle('d-none', apps.length <= 1);
    if (quickGrid) {
      quickGrid.innerHTML = apps.map((a) => `
        <a href="javascript:void(0)" onclick="SimDemo.openApp('${a.key}')" title="${esc(a.short)}" class="sim-squircle sim-quick-sq ${esc(a.sq)}">
          <i class="bi ${esc(a.icon)}"></i>
        </a>
      `).join('');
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
      case 'presensi_scan': html = SimModulesA.renderPresensiScan(db); break;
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
    quickScan(code) {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): tidak dapat mencatat scan.' }); return; }
      const nis = String(code || '').trim();
      const s = db.siswas.find((x) => x.nis === nis || x.nisn === nis);
      if (!s) { Swal.fire({ toast: true, icon: 'error', title: 'NIS ' + nis + ' tidak ditemukan.' }); return; }
      const ex = db.presensi.find((p) => p.id_siswa === s.id && p.tanggal === SimStore.today);
      const nowMs = Date.now();
      const jam = new Date(nowMs).toTimeString().slice(0, 5);
      if (!ex) {
        db.presensi.unshift({ id: nowMs, id_siswa: s.id, tanggal: SimStore.today, jam_masuk: jam, jam_pulang: '', status: 'Hadir', metode: 'usb_scanner', last_scan_ms: nowMs });
        SimStore.enqueueWa(s.no_wa, s.ortu, 'presensi_masuk', `[SMKN 1 Masbagik] ${s.nama} (${s.rombel}) tercatat MASUK pukul ${jam} WITA (Tepat Waktu).`);
        SimStore.save();
        Swal.fire({ toast: true, icon: 'success', title: `MASUK • ${jam} WITA — ${s.nama} → WA Outbox (18 ms)` });
      } else if (ex.last_scan_ms && (nowMs - ex.last_scan_ms) < 5 * 60 * 1000) {
        Swal.fire({ toast: true, icon: 'warning', title: `Debounce anti-duplikat (<5 mnt): ${s.nama} baru saja dipindai.` });
      } else if (!ex.jam_pulang) {
        ex.jam_pulang = jam;
        ex.last_scan_ms = nowMs;
        SimStore.enqueueWa(s.no_wa, s.ortu, 'presensi_pulang', `[SMKN 1 Masbagik] ${s.nama} (${s.rombel}) tercatat PULANG pukul ${jam} WITA.`);
        SimStore.save();
        Swal.fire({ toast: true, icon: 'success', title: `PULANG • ${jam} WITA — ${s.nama} → WA Outbox` });
      } else {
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
      Swal.fire({ toast: true, icon: 'info', title: `${count} siswa belum hadir ditandai Alfa & diantrekan ke WA Outbox.` });
      render();
    },
    processWa() {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      let c = 0;
      db.waOutbox.forEach((w) => { if (w.status === 'pending') { w.status = 'sent'; c++; } });
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: `${c} antrean pesan WhatsApp berhasil dikirim (cron_wa).` });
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
      db.surats.push({ id: Date.now(), id_siswa: sid, tanggal: SimStore.today, poin });
      SimStore.enqueueWa(s.no_wa, s.ortu, 'bk_surat_panggilan', `[SMKN 1 Masbagik] Surat Panggilan Pembinaan diterbitkan a.n ${s.nama} (${poin} poin valid).`);
      SimStore.save();
      Swal.fire({ icon: 'success', title: 'Surat Panggilan PDF Siap + WA Terantre', text: `Nomor: 421.5/001/BK-SMKN1MBG/2026 a.n ${s.nama} (${s.rombel}, ${poin} poin valid). Notifikasi telah masuk WA Outbox.` });
      render();
    },
    addPrestasiPrompt() {
      const db = SimStore.get();
      if (db.role === 'asesor') { Swal.fire({ toast: true, icon: 'warning', title: 'Mode Asesor (Read-Only): akses tulis diblokir.' }); return; }
      db.prestasis.unshift({ id: Date.now(), id_siswa: 1, nama: 'Juara 1 Lomba Cyber Security SMK Tingkat Nasional', tingkat: 'Nasional', peringkat: 'Juara 1', poin: 50, tanggal: SimStore.today });
      SimStore.save();
      Swal.fire({ toast: true, icon: 'success', title: 'Prestasi ditambahkan → Komponen 4 Portal SPMI otomatis bertambah!' });
      render();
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
      Swal.fire({ toast: true, icon: 'success', title: 'Import CSV Dapodik sukses: 1 baris valid masuk, baris duplikat/kosong otomatis dilewati.' });
      render();
    },
    addSiswaPrompt() {
      this.importSampleCsv();
    },
    previewCard() {
      this.go('master', 'kartu');
    },
    appendScanCode(code) {
      const el = document.getElementById('srpItems');
      if (!el) return;
      const arr = el.value.split(/[\s,;]+/).filter(Boolean);
      if (!arr.includes(code)) arr.push(code);
      el.value = arr.join(', ');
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
      const items = db.asets.filter((a) => mode === 'perpus' ? a.jenis === 'perpus' : a.jenis === 'sarpras');
      Swal.fire({ icon: 'info', title: `Stiker Barcode Siap Cetak (${items.length} item)`, text: items.map((i) => i.kode + ' (' + i.nama + ')').join(' • ') });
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
      db.jurnals.unshift({ id: Date.now(), id_jadwal: jid, tanggal: SimStore.today, rombel: j.rombel, mapel: j.mapel, guru: j.guru, materi });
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
      const map = { siakad: ['siakad','monitoring'], sarpras: ['sarpras',''], dokumen: ['spmi',''], presensi: ['presensi_rekap','rekap'], bk: ['bk','validasi'], prestasi: ['bk','prestasi'] };
      const [p, s] = map[key] || ['portal',''];
      Swal.fire({ toast: true, icon: 'info', title: 'Membuka bukti transaksi riil...' });
      this.go(p, s);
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
