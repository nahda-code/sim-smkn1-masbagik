/* ==========================================================================
   SIM SMKN 1 Masbagik — Global UI Interactions
   ========================================================================== */
document.addEventListener('DOMContentLoaded', function () {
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
  if (window.innerWidth >= 992 && localStorage.getItem('sim_sidebar_mini') === '1') {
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
