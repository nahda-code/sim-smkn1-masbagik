/* ==========================================================================
   SIM SMKN 1 Masbagik — Global UI Interactions & School-Logo Preloader
   ========================================================================== */
(function (global) {
  'use strict';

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

  document.addEventListener('DOMContentLoaded', function () {
    // Graceful hide of initial branded school-logo preloader
    const loader = document.getElementById('simLogoLoader');
    if (loader && loader.classList.contains('is-active')) {
      setTimeout(function () {
        SimLoader.hide();
      }, 340);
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

    // Show branded logo loading on forms tagged with data-load-form (e.g. Login SSO / Switch TA)
    document.querySelectorAll('form[data-load-form]').forEach(function (f) {
      f.addEventListener('submit', function () {
        SimLoader.show(f.getAttribute('data-load-form') || 'Memproses...');
      });
    });

    // Safety hide on bfcache restore (Back button)
    window.addEventListener('pageshow', function (ev) {
      if (ev.persisted) SimLoader.hide();
    });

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
