/* ==========================================================================
   SIM SMKN 1 Masbagik — Global Glossy Theme, WITA Clock, Launchpad & Preloader
   ========================================================================== */
(function (global) {
  'use strict';

  const THEME_KEY = 'sim_glossy_theme';

  const SimTheme = {
    get() {
      const saved = localStorage.getItem(THEME_KEY);
      return saved === 'light' ? 'light' : 'dark';
    },
    apply(mode) {
      const m = mode === 'light' ? 'light' : 'dark';
      document.documentElement.classList.toggle('theme-dark', m === 'dark');
      document.documentElement.classList.toggle('theme-light', m === 'light');
      localStorage.setItem(THEME_KEY, m);
      this.syncUI();
    },
    toggle() {
      this.apply(this.get() === 'dark' ? 'light' : 'dark');
    },
    syncUI() {
      const isDark = this.get() === 'dark';
      document.querySelectorAll('[data-theme-icon]').forEach(function (el) {
        el.innerHTML = isDark
          ? '<i class="bi bi-sun-fill" style="color:#FBBF24"></i>'
          : '<i class="bi bi-moon-stars-fill" style="color:#4F46E5"></i>';
      });
      document.querySelectorAll('[data-theme-label]').forEach(function (el) {
        el.textContent = isDark ? 'Light Glossy' : 'Dark Glossy';
      });
    },
  };
  global.SimTheme = SimTheme;

  // Apply saved theme immediately before paint
  SimTheme.apply(SimTheme.get());

  const SimLoader = {
    show(message) {
      const el = document.getElementById('simLogoLoader');
      if (!el) return;
      const txt = document.getElementById('simLoaderText');
      if (txt && message) txt.textContent = message;
      el.classList.add('is-active');
    },
    hide() {
      const el = document.getElementById('simLogoLoader');
      if (!el) return;
      el.classList.remove('is-active');
    },
  };
  global.SimLoader = SimLoader;

  function updateWitaClocks() {
    const els = document.querySelectorAll('[data-wita-clock]');
    if (!els.length) return;
    const now = new Date();
    const jam = now.toLocaleTimeString('id-ID', { hour12: false, timeZone: 'Asia/Makassar' });
    const tgl = now.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Makassar' });
    els.forEach(function (el) {
      el.textContent = el.dataset.witaClock === 'full' ? `${tgl} • ${jam} WITA` : `${jam} WITA`;
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    SimTheme.syncUI();
    updateWitaClocks();
    setInterval(updateWitaClocks, 1000);

    // Graceful hide of initial branded school-logo preloader
    const loader = document.getElementById('simLogoLoader');
    if (loader && loader.classList.contains('is-active')) {
      setTimeout(function () {
        SimLoader.hide();
      }, 360);
    }

    // Trigger branded logo loading when navigating between Portal & Apps
    document.addEventListener('click', function (e) {
      const link = e.target && e.target.closest ? e.target.closest('a[data-load-msg]') : null;
      if (!link || link.target === '_blank' || e.ctrlKey || e.metaKey || e.shiftKey) return;
      const href = link.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
      e.preventDefault();
      SimLoader.show(link.getAttribute('data-load-msg') || 'Memuat aplikasi...');
      setTimeout(function () {
        window.location.href = href;
      }, 360);
    });

    // Show branded logo loading on forms tagged with data-load-form
    document.querySelectorAll('form[data-load-form]').forEach(function (f) {
      f.addEventListener('submit', function () {
        SimLoader.show(f.getAttribute('data-load-form') || 'Memproses...');
      });
    });

    // Safety hide on bfcache restore
    window.addEventListener('pageshow', function (ev) {
      if (ev.persisted) SimLoader.hide();
    });

    // Launchpad category filter & live search (CI4 Portal)
    const searchInp = document.getElementById('searchIconInput');
    const catButtons = document.querySelectorAll('[data-cat-pill]');
    let activeCat = 'all';

    function filterLaunchpad() {
      const q = (searchInp ? searchInp.value : '').toLowerCase().trim();
      const tiles = document.querySelectorAll('.sim-app-tile[data-cat]');
      let visible = 0;
      tiles.forEach(function (tile) {
        const cat = tile.dataset.cat || 'all';
        const txt = (tile.textContent || '').toLowerCase();
        const show = (activeCat === 'all' || cat === activeCat) && (!q || txt.includes(q));
        tile.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      const empty = document.getElementById('portalEmptyState');
      if (empty) empty.classList.toggle('d-none', visible > 0);
    }

    if (searchInp) {
      searchInp.addEventListener('input', filterLaunchpad);
    }
    catButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        activeCat = btn.dataset.catPill || 'all';
        catButtons.forEach(function (b) { b.classList.toggle('active', b === btn); });
        filterLaunchpad();
      });
    });
    global.simResetPortalFilter = function () {
      activeCat = 'all';
      if (searchInp) searchInp.value = '';
      catButtons.forEach(function (b) { b.classList.toggle('active', (b.dataset.catPill || '') === 'all'); });
      filterLaunchpad();
    };

    // Sidebar toggle (desktop collapse / mobile drawer)
    const toggleBtn = document.getElementById('simSidebarToggle');
    const backdrop = document.getElementById('simBackdrop');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', function () {
        if (window.innerWidth < 992) {
          document.body.classList.toggle('sim-drawer-open');
        } else {
          document.body.classList.toggle('sim-sidebar-collapsed');
          localStorage.setItem('sim_sidebar_mini', document.body.classList.contains('sim-sidebar-collapsed') ? '1' : '0');
        }
      });
    }
    if (backdrop) {
      backdrop.addEventListener('click', function () {
        document.body.classList.remove('sim-drawer-open');
      });
    }
    if (window.innerWidth >= 992 && !document.body.classList.contains('sim-portal-mode') && localStorage.getItem('sim_sidebar_mini') === '1') {
      document.body.classList.add('sim-sidebar-collapsed');
    }

    // Init all DataTables
    if (window.SimDataTable) {
      window.SimDataTable.initAll();
    }

    // Confirm delete forms via SweetAlert2 modal
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (form.dataset.confirmed === '1') return;
        e.preventDefault();
        Swal.fire({
          icon: 'warning',
          title: form.dataset.confirmTitle || 'Konfirmasi Aksi',
          text: form.dataset.confirm || 'Yakin ingin melanjutkan tindakan ini?',
          showCancelButton: true,
          confirmButtonText: 'Ya, Lanjutkan',
          cancelButtonText: 'Batal',
        }).then(function (res) {
          if (res.isConfirmed) {
            form.dataset.confirmed = '1';
            form.submit();
          }
        });
      });
    });

    // Render flash messages as clean top-right toast
    const flashSuccess = document.body.dataset.flashSuccess;
    const flashError = document.body.dataset.flashError;
    if (flashSuccess) {
      Swal.fire({ toast: true, icon: 'success', title: flashSuccess });
    }
    if (flashError) {
      Swal.fire({ toast: true, icon: 'error', title: flashError, timer: 4500 });
    }
  });
})(window);
