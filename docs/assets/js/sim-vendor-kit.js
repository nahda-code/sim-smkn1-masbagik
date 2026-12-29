/* ==========================================================================
   SIM Vendor Kit (Zero-CDN Local Bundle — Hardened)
   - Swal.fire() XSS-Safe SweetAlert2-compatible Toast & Confirm Modal
   - JsBarcode() Real ISO Code-128B SVG Generator (10x quiet zone)
   - QRCode() Real Scannable ISO/IEC 18004 QR Code (V1-V4, Byte, ECC-L, RS)
   - SimDataTable() Indonesian Instant Search, Page Size & Pagination
   ========================================================================== */
(function (global) {
  'use strict';

  function escHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
  }

  /* ---------- 1. XSS-Safe SweetAlert2-Compatible Notification API ---------- */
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
      const safeTitle = escHtml(cfg.title || '');
      const safeText = escHtml(cfg.text || '');

      if (cfg.toast) {
        const stack = ensureToastStack();
        const el = document.createElement('div');
        el.className = 'sim-toast';
        el.innerHTML = iconMarkup(cfg.icon || 'success') + '<div>' + safeTitle + (safeText ? '<div class="text-muted fw-normal small">' + safeText + '</div>' : '') + '</div>';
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
          '<h5 class="fw-bold mb-2">' + (safeTitle || 'Konfirmasi') + '</h5>' +
          (safeText ? '<p class="text-muted small mb-4">' + safeText + '</p>' : '<div class="mb-3"></div>') +
          '<div class="d-flex justify-content-center gap-2">' +
          (cfg.showCancelButton ? '<button type="button" class="btn-sim btn-sim-outline" data-swal="cancel">' + escHtml(cfg.cancelButtonText || 'Batal') + '</button>' : '') +
          '<button type="button" class="btn-sim ' + (cfg.icon === 'warning' || cfg.icon === 'error' ? 'btn-sim-rose' : 'btn-sim-primary') + '" data-swal="confirm">' + escHtml(cfg.confirmButtonText || 'Ya, Lanjutkan') + '</button>' +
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

  /* ---------- 2. ISO Code-128B Barcode SVG Generator (10x quiet zone) ---------- */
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
    const codes = [104];
    let checksum = 104;
    for (let i = 0; i < val.length; i++) {
      let c = val.charCodeAt(i) - 32;
      if (c < 0 || c > 95) c = 0;
      codes.push(c);
      checksum += c * (i + 1);
    }
    codes.push(checksum % 103);
    codes.push(106);

    let x = 10; // ISO 10x quiet zone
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
    const totalW = x + 10;
    const totalH = opts.height + (opts.displayValue ? 15 : 4);
    const label = opts.displayValue
      ? '<text x="' + (totalW / 2) + '" y="' + (opts.height + 12) + '" text-anchor="middle" font-family="monospace" font-size="' + opts.fontSize + '" fill="#0f172a">' + escHtml(val) + '</text>'
      : '';
    const svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + totalW + ' ' + totalH + '" style="max-width:100%;height:auto;display:block">' + rects + label + '</svg>';
    if (el.tagName && el.tagName.toLowerCase() === 'svg') {
      el.setAttribute('viewBox', '0 0 ' + totalW + ' ' + totalH);
      el.innerHTML = rects + label;
    } else {
      el.innerHTML = svg;
    }
  }

  /* ---------- 3. Real ISO/IEC 18004 Scannable QR Code (V1–V4, Byte Mode, ECC-L) ---------- */
  const GF_EXP = new Uint8Array(512);
  const GF_LOG = new Uint8Array(256);
  (function initGf() {
    let x = 1;
    for (let i = 0; i < 255; i++) {
      GF_EXP[i] = x;
      GF_LOG[x] = i;
      x <<= 1;
      if (x & 256) x ^= 0x11d;
    }
    for (let i = 255; i < 512; i++) GF_EXP[i] = GF_EXP[i - 255];
  })();

  function gfMul(a, b) {
    return a === 0 || b === 0 ? 0 : GF_EXP[GF_LOG[a] + GF_LOG[b]];
  }

  function rsGenerator(ecLen) {
    let poly = [1];
    for (let i = 0; i < ecLen; i++) {
      const next = new Array(poly.length + 1).fill(0);
      const factor = GF_EXP[i];
      for (let j = 0; j < poly.length; j++) {
        next[j] ^= poly[j];
        next[j + 1] ^= gfMul(poly[j], factor);
      }
      poly = next;
    }
    return poly;
  }

  function rsRemainder(data, ecLen) {
    const gen = rsGenerator(ecLen);
    const res = new Uint8Array(ecLen);
    for (const b of data) {
      const factor = b ^ res[0];
      for (let i = 0; i < ecLen - 1; i++) res[i] = res[i + 1];
      res[ecLen - 1] = 0;
      for (let i = 0; i < ecLen; i++) res[i] ^= gfMul(gen[i + 1], factor);
    }
    return Array.from(res);
  }

  // Version configs for ECC-L (single block): [version, size, dataCodewords, ecCodewords, alignCenter]
  const QR_VERSIONS = [
    { ver: 1, n: 21, dc: 19, ec: 7,  align: 0 },
    { ver: 2, n: 25, dc: 34, ec: 10, align: 18 },
    { ver: 3, n: 29, dc: 55, ec: 15, align: 22 },
    { ver: 4, n: 33, dc: 80, ec: 20, align: 26 },
  ];

  function buildQrMatrix(text) {
    const bytes = Array.from(new TextEncoder().encode(String(text || '0')));
    const cfg = QR_VERSIONS.find((v) => bytes.length + 2 <= v.dc) || QR_VERSIONS[QR_VERSIONS.length - 1];
    const payload = bytes.slice(0, cfg.dc - 2);

    // Bit stream: 0100 (byte mode), 8-bit length, payload bytes, terminator, pad bytes
    const bits = [];
    const pushBits = (val, len) => { for (let i = len - 1; i >= 0; i--) bits.push((val >>> i) & 1); };
    pushBits(0b0100, 4);
    pushBits(payload.length, 8);
    payload.forEach((b) => pushBits(b, 8));
    pushBits(0, Math.min(4, cfg.dc * 8 - bits.length));
    while (bits.length % 8 !== 0) bits.push(0);
    const dataCw = [];
    for (let i = 0; i < bits.length; i += 8) {
      let v = 0;
      for (let j = 0; j < 8; j++) v = (v << 1) | bits[i + j];
      dataCw.push(v);
    }
    let padToggle = true;
    while (dataCw.length < cfg.dc) {
      dataCw.push(padToggle ? 0xec : 0x11);
      padToggle = !padToggle;
    }

    const codewords = dataCw.concat(rsRemainder(dataCw, cfg.ec));
    const n = cfg.n;
    const mat = Array.from({ length: n }, () => Array(n).fill(0));
    const isFunc = Array.from({ length: n }, () => Array(n).fill(false));

    function setFunc(r, c, val) {
      if (r < 0 || r >= n || c < 0 || c >= n) return;
      mat[r][c] = val ? 1 : 0;
      isFunc[r][c] = true;
    }

    // Finder patterns + separators
    function drawFinder(ox, oy) {
      for (let r = -1; r <= 7; r++) {
        for (let c = -1; c <= 7; c++) {
          const inBox = r >= 0 && r <= 6 && c >= 0 && c <= 6;
          const dark = inBox && (r === 0 || r === 6 || c === 0 || c === 6 || (r >= 2 && r <= 4 && c >= 2 && c <= 4));
          setFunc(oy + r, ox + c, dark);
        }
      }
    }
    drawFinder(0, 0);
    drawFinder(n - 7, 0);
    drawFinder(0, n - 7);

    // Alignment pattern (v2-v4)
    if (cfg.align > 0) {
      const a = cfg.align;
      for (let r = -2; r <= 2; r++) {
        for (let c = -2; c <= 2; c++) {
          const dark = Math.abs(r) === 2 || Math.abs(c) === 2 || (r === 0 && c === 0);
          setFunc(a + r, a + c, dark);
        }
      }
    }

    // Timing patterns
    for (let i = 8; i < n - 8; i++) {
      setFunc(6, i, i % 2 === 0);
      setFunc(i, 6, i % 2 === 0);
    }

    // Dark module + reserve format info areas
    setFunc(n - 8, 8, true);
    for (let i = 0; i < 9; i++) {
      if (!isFunc[8][i]) setFunc(8, i, false);
      if (!isFunc[i][8]) setFunc(i, 8, false);
    }
    for (let i = 0; i < 8; i++) {
      if (!isFunc[8][n - 1 - i]) setFunc(8, n - 1 - i, false);
      if (!isFunc[n - 1 - i][8]) setFunc(n - 1 - i, 8, false);
    }

    // Place data bits in upward/downward zigzag with Mask 0: (r + c) % 2 === 0
    const allBits = [];
    codewords.forEach((cw) => { for (let i = 7; i >= 0; i--) allBits.push((cw >>> i) & 1); });
    let bi = 0;
    let upward = true;
    for (let col = n - 1; col >= 1; col -= 2) {
      if (col === 6) col--;
      for (let i = 0; i < n; i++) {
        const r = upward ? n - 1 - i : i;
        for (let dx = 0; dx < 2; dx++) {
          const c = col - dx;
          if (!isFunc[r][c]) {
            const bit = bi < allBits.length ? allBits[bi++] : 0;
            const mask = ((r + c) % 2 === 0) ? 1 : 0;
            mat[r][c] = bit ^ mask;
          }
        }
      }
      upward = !upward;
    }

    // Format info for ECC-L (01) + Mask 0 (000) => 5-bit 01000 => BCH(15,5) ^ 0x5412 = 0x77c4 (111011111000100)
    const fmt = 0x77c4;
    const fmtBit = (i) => (fmt >>> i) & 1; // bit 0 is LSB, bit 14 is MSB
    const coordsA = [[8,0],[8,1],[8,2],[8,3],[8,4],[8,5],[8,7],[8,8],[7,8],[5,8],[4,8],[3,8],[2,8],[1,8],[0,8]];
    const coordsB = [[n-1,8],[n-2,8],[n-3,8],[n-4,8],[n-5,8],[n-6,8],[n-7,8],[8,n-8],[8,n-7],[8,n-6],[8,n-5],[8,n-4],[8,n-3],[8,n-2],[8,n-1]];
    for (let i = 0; i < 15; i++) {
      const bit = fmtBit(14 - i);
      mat[coordsA[i][0]][coordsA[i][1]] = bit;
      mat[coordsB[i][0]][coordsB[i][1]] = bit;
    }

    return mat;
  }

  function renderQrSvg(text, size) {
    const mat = buildQrMatrix(text);
    const n = mat.length;
    const qz = 2;
    const s = size || 68;
    let cells = '';
    for (let r = 0; r < n; r++) {
      for (let c = 0; c < n; c++) {
        if (mat[r][c]) cells += '<rect x="' + (c + qz) + '" y="' + (r + qz) + '" width="1" height="1" fill="#0f172a"/>';
      }
    }
    return '<svg xmlns="http://www.w3.org/2000/svg" width="' + s + '" height="' + s + '" viewBox="0 0 ' + (n + qz * 2) + ' ' + (n + qz * 2) + '" style="background:#fff;border-radius:4px;display:block">' + cells + '</svg>';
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
      const winStart = Math.max(1, currentPage - 2);
      const winEnd = Math.min(totalPages, winStart + 4);
      for (let p = winStart; p <= winEnd; p++) {
        pagesEl.appendChild(makeBtn(String(p), p, false, p === currentPage));
      }
      pagesEl.appendChild(makeBtn('›', Math.min(totalPages, currentPage + 1), currentPage === totalPages, false));
    }

    sizeSel.addEventListener('change', () => { pageSize = parseInt(sizeSel.value, 10); currentPage = 1; render(); });
    searchInp.addEventListener('input', () => { query = searchInp.value; currentPage = 1; render(); });
    render();
  }

  // =========================================================================
  // 5. UNIVERSAL DECLARATIVE EDIT / CREATE MODAL HELPER (SimEditModal)
  // =========================================================================
  const SimEditModal = {
    open(selector, title, values, isCreate) {
      const modalEl = typeof selector === 'string' ? document.querySelector(selector) : selector;
      if (!modalEl) return;
      const form = modalEl.querySelector('form');
      if (form) {
        form.reset();
        const idField = form.querySelector('input[name="id"]');
        if (idField) idField.value = '';
        form.querySelectorAll('input[type="checkbox"]').forEach((cb) => { cb.checked = false; });
        form.querySelectorAll('[data-req-create]').forEach((el) => {
          if (isCreate) el.setAttribute('required', 'required');
          else el.removeAttribute('required');
        });
      }
      const titleEl = modalEl.querySelector('.modal-title');
      if (titleEl && title) titleEl.textContent = title;

      if (form && values && typeof values === 'object') {
        Object.keys(values).forEach((key) => {
          const val = values[key];
          if (Array.isArray(val)) {
            const cbs = form.querySelectorAll('input[name="' + key + '[]"], input[name="' + key + '"]');
            cbs.forEach((cb) => { cb.checked = val.includes(cb.value); });
            return;
          }
          const el = form.querySelector('[name="' + key + '"]');
          if (!el) return;
          if (el.type === 'checkbox') {
            el.checked = val === true || val === 1 || val === '1';
          } else if (el.type !== 'file') {
            el.value = val ?? '';
          }
        });
      }

      if (global.bootstrap && global.bootstrap.Modal) {
        global.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    },
  };

  if (typeof document !== 'undefined' && document.addEventListener) {
    document.addEventListener('click', (e) => {
      const editBtn = e.target && e.target.closest ? e.target.closest('[data-sim-edit]') : null;
      if (editBtn) {
        e.preventDefault();
        let vals = {};
        try { vals = JSON.parse(editBtn.getAttribute('data-sim-values') || '{}'); } catch (_) {}
        SimEditModal.open(editBtn.getAttribute('data-sim-edit'), editBtn.getAttribute('data-sim-title') || 'Edit Data', vals, false);
        return;
      }
      const createBtn = e.target && e.target.closest ? e.target.closest('[data-sim-create]') : null;
      if (createBtn) {
        e.preventDefault();
        SimEditModal.open(createBtn.getAttribute('data-sim-create'), createBtn.getAttribute('data-sim-title') || 'Tambah Data', null, true);
      }
    });
  }

  global.Swal = Swal;
  global.JsBarcode = JsBarcode;
  global.QRCode = QRCode;
  global.SimEditModal = SimEditModal;
  global.SimDataTable = { init: initDataTable, initAll: () => document.querySelectorAll('table[data-sim-dt]').forEach(initDataTable) };
})(window);
