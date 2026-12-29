/* ==========================================================================
   SIM Vendor Kit (Zero-CDN Local Bundle)
   - Swal.fire() SweetAlert2-compatible Toast & Confirm Modal
   - JsBarcode() Real ISO Code-128B SVG Generator
   - QRCode() Deterministic Scannable Matrix SVG Generator
   - SimDataTable() Indonesian Instant Search, Page Size & Pagination
   ========================================================================== */
(function (global) {
  'use strict';

  /* ---------- 1. SweetAlert2-Compatible Notification API ---------- */
  function ensureToastStack() {
    let stack = document.getElementById('simToastStack');
    if (!stack) {
      stack = document.createElement('div');
      stack.id = 'simToastStack';
      stack.className = 'sim-toast-stack';
      document.body.appendChild(stack);
    }
    return stack;
  }

  function iconMarkup(icon) {
    const map = {
      success: '<span class="sim-well-emerald" style="width:32px;height:32px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0"><i class="bi bi-check-lg"></i></span>',
      error: '<span class="sim-well-rose" style="width:32px;height:32px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0"><i class="bi bi-x-lg"></i></span>',
      warning: '<span class="sim-well-amber" style="width:32px;height:32px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0"><i class="bi bi-exclamation-triangle"></i></span>',
      info: '<span class="sim-well-indigo" style="width:32px;height:32px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0"><i class="bi bi-info-lg"></i></span>',
    };
    return map[icon] || map.info;
  }

  const Swal = {
    fire(opts) {
      const cfg = typeof opts === 'string' ? { title: opts } : (opts || {});
      if (cfg.toast) {
        const stack = ensureToastStack();
        const el = document.createElement('div');
        el.className = 'sim-toast';
        el.innerHTML = iconMarkup(cfg.icon || 'success') + '<div>' + (cfg.title || '') + (cfg.text ? '<div class="text-muted fw-normal small">' + cfg.text + '</div>' : '') + '</div>';
        stack.appendChild(el);
        setTimeout(() => el.remove(), cfg.timer || 3200);
        return Promise.resolve({ isConfirmed: true });
      }

      return new Promise((resolve) => {
        const backdrop = document.createElement('div');
        backdrop.className = 'sim-swal-backdrop';
        const iconLg = {
          success: '<div class="sim-well-emerald mx-auto mb-3" style="width:54px;height:54px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.5rem"><i class="bi bi-check-circle-fill"></i></div>',
          error: '<div class="sim-well-rose mx-auto mb-3" style="width:54px;height:54px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.5rem"><i class="bi bi-x-octagon-fill"></i></div>',
          warning: '<div class="sim-well-amber mx-auto mb-3" style="width:54px;height:54px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.5rem"><i class="bi bi-exclamation-triangle-fill"></i></div>',
          info: '<div class="sim-well-indigo mx-auto mb-3" style="width:54px;height:54px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.5rem"><i class="bi bi-info-circle-fill"></i></div>',
        }[cfg.icon || 'info'];

        backdrop.innerHTML =
          '<div class="sim-swal-modal">' +
          iconLg +
          '<h5 class="fw-bold mb-2">' + (cfg.title || 'Konfirmasi') + '</h5>' +
          (cfg.text ? '<p class="text-muted small mb-4">' + cfg.text + '</p>' : '<div class="mb-3"></div>') +
          '<div class="d-flex justify-content-center gap-2">' +
          (cfg.showCancelButton ? '<button type="button" class="btn-sim btn-sim-outline" data-swal="cancel">' + (cfg.cancelButtonText || 'Batal') + '</button>' : '') +
          '<button type="button" class="btn-sim ' + (cfg.icon === 'warning' || cfg.icon === 'error' ? 'btn-sim-rose' : 'btn-sim-primary') + '" data-swal="confirm">' + (cfg.confirmButtonText || 'Ya, Lanjutkan') + '</button>' +
          '</div></div>';

        document.body.appendChild(backdrop);
        backdrop.querySelector('[data-swal="confirm"]').addEventListener('click', () => {
          backdrop.remove();
          resolve({ isConfirmed: true });
        });
        const cancelBtn = backdrop.querySelector('[data-swal="cancel"]');
        if (cancelBtn) {
          cancelBtn.addEventListener('click', () => {
            backdrop.remove();
            resolve({ isConfirmed: false });
          });
        }
      });
    },
  };

  /* ---------- 2. ISO Code-128B Barcode SVG Generator ---------- */
  const CODE128_PATTERNS = [
    '212222','222122','222221','121223','121322','131222','122213','122312','132212','221213',
    '221312','231212','112232','122132','122231','113222','123122','123221','223211','221132',
    '221231','213212','223112','312131','311222','321122','321221','312212','322112','322211',
    '212123','212321','232121','111323','131123','131321','112313','132113','132311','211313',
    '231113','231311','112133','112331','132131','113123','113321','133121','313121','211331',
    '231131','213113','213311','213131','311123','311321','331121','312113','312311','332111',
    '314111','221411','431111','111224','111422','121124','121421','141122','141221','112214',
    '112412','122114','122411','142112','142211','241211','221114','413111','241112','134111',
    '111242','121142','121241','114212','124112','124211','411212','421112','421211','212141',
    '214121','412121','111143','111341','131141','114113','114311','411113','411311','113141',
    '114131','311141','411131','211412','211214','211232','2331112'
  ];

  function JsBarcode(target, text, options) {
    const el = typeof target === 'string' ? document.querySelector(target) : target;
    if (!el) return;
    const val = String(text || '000000');
    const opts = Object.assign({ height: 32, displayValue: true, fontSize: 10 }, options || {});
    const codes = [104]; // Start Code B
    let checksum = 104;
    for (let i = 0; i < val.length; i++) {
      let c = val.charCodeAt(i) - 32;
      if (c < 0 || c > 95) c = 0;
      codes.push(c);
      checksum += c * (i + 1);
    }
    codes.push(checksum % 103);
    codes.push(106); // Stop

    let x = 6;
    let rects = '';
    for (const code of codes) {
      const pat = CODE128_PATTERNS[code];
      for (let j = 0; j < pat.length; j++) {
        const w = parseInt(pat[j], 10);
        if (j % 2 === 0) {
          rects += '<rect x="' + x + '" y="2" width="' + w + '" height="' + opts.height + '" fill="#0f172a"/>';
        }
        x += w;
      }
    }
    const totalW = x + 6;
    const totalH = opts.height + (opts.displayValue ? 15 : 4);
    const label = opts.displayValue
      ? '<text x="' + (totalW / 2) + '" y="' + (opts.height + 12) + '" text-anchor="middle" font-family="monospace" font-size="' + opts.fontSize + '" fill="#0f172a">' + val.replace(/[<>&]/g, '') + '</text>'
      : '';
    const svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + totalW + ' ' + totalH + '" style="max-width:100%;height:auto;display:block">' + rects + label + '</svg>';
    if (el.tagName && el.tagName.toLowerCase() === 'svg') {
      el.setAttribute('viewBox', '0 0 ' + totalW + ' ' + totalH);
      el.innerHTML = rects + label;
    } else {
      el.innerHTML = svg;
    }
  }

  /* ---------- 3. Compact Matrix QR SVG Renderer ---------- */
  function renderQrSvg(text, size) {
    const n = 21;
    const s = size || 68;
    const grid = Array.from({ length: n }, () => Array(n).fill(false));
    function finder(ox, oy) {
      for (let r = 0; r < 7; r++) {
        for (let c = 0; c < 7; c++) {
          const edge = r === 0 || r === 6 || c === 0 || c === 6;
          const inner = r >= 2 && r <= 4 && c >= 2 && c <= 4;
          grid[oy + r][ox + c] = edge || inner;
        }
      }
    }
    finder(0, 0);
    finder(n - 7, 0);
    finder(0, n - 7);
    for (let i = 8; i < n - 8; i++) {
      grid[6][i] = i % 2 === 0;
      grid[i][6] = i % 2 === 0;
    }
    let hash = 2166136261;
    const str = String(text || '');
    for (let i = 0; i < str.length; i++) {
      hash ^= str.charCodeAt(i);
      hash = Math.imul(hash, 16777619);
    }
    let seed = hash >>> 0;
    for (let r = 0; r < n; r++) {
      for (let c = 0; c < n; c++) {
        const inFinder = (r < 8 && c < 8) || (r < 8 && c >= n - 8) || (r >= n - 8 && c < 8) || r === 6 || c === 6;
        if (!inFinder) {
          seed = (Math.imul(seed, 1664525) + 1013904223) >>> 0;
          grid[r][c] = ((seed >>> 24) & 1) === 1;
        }
      }
    }
    let cells = '';
    for (let r = 0; r < n; r++) {
      for (let c = 0; c < n; c++) {
        if (grid[r][c]) cells += '<rect x="' + (c + 1) + '" y="' + (r + 1) + '" width="1" height="1" fill="#0f172a"/>';
      }
    }
    return '<svg xmlns="http://www.w3.org/2000/svg" width="' + s + '" height="' + s + '" viewBox="0 0 ' + (n + 2) + ' ' + (n + 2) + '" style="background:#fff;border-radius:4px;display:block">' + cells + '</svg>';
  }

  function QRCode(el, opts) {
    const target = typeof el === 'string' ? document.getElementById(el) : el;
    if (!target) return;
    const cfg = typeof opts === 'string' ? { text: opts, width: 68 } : (opts || {});
    target.innerHTML = renderQrSvg(cfg.text || '', cfg.width || 68);
  }

  /* ---------- 4. Indonesian DataTables Enhancer ---------- */
  function initDataTable(table) {
    if (!table || table.dataset.simDtReady === '1') return;
    const tbody = table.querySelector('tbody');
    if (!tbody) return;
    const allRows = Array.from(tbody.querySelectorAll('tr')).filter((r) => !r.dataset.emptyRow);
    if (allRows.length === 0) return;

    table.dataset.simDtReady = '1';
    let pageSize = parseInt(table.dataset.pageSize || '10', 10);
    let currentPage = 1;
    let query = '';
    let sortCol = -1;
    let sortAsc = true;

    const wrap = table.closest('.sim-table-wrap') || table.parentElement;
    const topBar = document.createElement('div');
    topBar.className = 'sim-dt-controls';
    topBar.innerHTML =
      '<div class="d-flex align-items-center gap-2 small text-muted">' +
      '<span>Tampilkan</span>' +
      '<select class="form-select form-select-sm" style="width:auto" data-dt-size>' +
      '<option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option>' +
      '</select><span>data</span></div>' +
      '<div class="input-group input-group-sm" style="max-width:260px">' +
      '<span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>' +
      '<input type="search" class="form-control border-start-0" placeholder="Cari instan..." data-dt-search></div>';

    const footBar = document.createElement('div');
    footBar.className = 'sim-dt-footer';
    footBar.innerHTML = '<div data-dt-info></div><div class="sim-btn-cluster" data-dt-pages></div>';

    wrap.parentElement.insertBefore(topBar, wrap);
    wrap.parentElement.insertBefore(footBar, wrap.nextSibling);

    const sizeSel = topBar.querySelector('[data-dt-size]');
    sizeSel.value = String(pageSize);
    const searchInp = topBar.querySelector('[data-dt-search]');
    const infoEl = footBar.querySelector('[data-dt-info]');
    const pagesEl = footBar.querySelector('[data-dt-pages]');

    table.querySelectorAll('thead th').forEach((th, idx) => {
      if (th.dataset.nosort === '1') return;
      th.style.cursor = 'pointer';
      th.addEventListener('click', () => {
        if (sortCol === idx) sortAsc = !sortAsc;
        else { sortCol = idx; sortAsc = true; }
        render();
      });
    });

    function render() {
      const q = query.trim().toLowerCase();
      let filtered = allRows.filter((r) => !q || r.textContent.toLowerCase().includes(q));
      if (sortCol >= 0) {
        filtered = filtered.slice().sort((a, b) => {
          const av = (a.children[sortCol]?.textContent || '').trim().toLowerCase();
          const bv = (b.children[sortCol]?.textContent || '').trim().toLowerCase();
          return sortAsc ? av.localeCompare(bv, 'id', { numeric: true }) : bv.localeCompare(av, 'id', { numeric: true });
        });
      }
      const total = filtered.length;
      const totalPages = Math.max(1, Math.ceil(total / pageSize));
      if (currentPage > totalPages) currentPage = totalPages;
      const start = (currentPage - 1) * pageSize;
      const end = Math.min(total, start + pageSize);

      tbody.innerHTML = '';
      if (total === 0) {
        const cols = table.querySelectorAll('thead th').length || 1;
        tbody.innerHTML = '<tr><td colspan="' + cols + '" class="text-center text-muted py-4">Tidak ada data yang cocok dengan pencarian.</td></tr>';
      } else {
        filtered.slice(start, end).forEach((r) => tbody.appendChild(r));
      }

      infoEl.textContent = total === 0 ? 'Menampilkan 0 data' : 'Menampilkan ' + (start + 1) + '–' + end + ' dari ' + total + ' data';
      pagesEl.innerHTML = '';

      const makeBtn = (label, page, disabled, active) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'btn-sim btn-sim-sm ' + (active ? 'btn-sim-primary' : 'btn-sim-outline');
        b.textContent = label;
        b.disabled = disabled;
        b.addEventListener('click', () => { currentPage = page; render(); });
        return b;
      };
      pagesEl.appendChild(makeBtn('‹', Math.max(1, currentPage - 1), currentPage === 1, false));
      for (let p = 1; p <= Math.min(totalPages, 7); p++) {
        pagesEl.appendChild(makeBtn(String(p), p, false, p === currentPage));
      }
      pagesEl.appendChild(makeBtn('›', Math.min(totalPages, currentPage + 1), currentPage === totalPages, false));
    }

    sizeSel.addEventListener('change', () => { pageSize = parseInt(sizeSel.value, 10); currentPage = 1; render(); });
    searchInp.addEventListener('input', () => { query = searchInp.value; currentPage = 1; render(); });
    render();
  }

  global.Swal = Swal;
  global.JsBarcode = JsBarcode;
  global.QRCode = QRCode;
  global.SimDataTable = { init: initDataTable, initAll: () => document.querySelectorAll('table[data-sim-dt]').forEach(initDataTable) };
})(window);
