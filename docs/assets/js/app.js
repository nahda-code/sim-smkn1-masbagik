/* ==========================================================================
   SIM SMKN 1 Masbagik Demo Controller (GitHub Pages /docs)
   ========================================================================== */
(function (global) {
  'use strict';

  let currentPage = 'portal';
  let currentSub = '';
  let verifiedOrtuSiswa = null;
  let spmiChartInstance = null;

  const titles = {
    portal: 'Dashboard Portal Eksekutif',
    master: 'Master Data, CSV Dapodik & Kartu CR80',
    presensi_scan: 'Kios Scan E-Presensi Dual-Device',
    presensi_rekap: 'Rekap Presensi & Validasi Izin',
    izin_ortu: 'Portal Izin Publik Orang Tua',
    wa: 'Antrean WhatsApp (wa_outbox)',
    lapor: 'Portal Lapor Guru (Mobile-First)',
    bk: 'Validasi Berjenjang & E-BK',
    sarpras: 'Sarpras Bengkel & Kantor Sarana',
    perpus: 'Perpustakaan Sekolah (Double-Scan)',
    siakad: 'SIAKAD, Jadwal Anti-Bentrok & Jurnal',
    spmi: 'Portal SPMI & Siklus PPEPP (BAN-PDM)',
    asesor: 'Mode Visitasi Asesor (100% Read-Only)',
  };

  function render() {
    const db = SimStore.get();
    const meta = db.rolesMeta[db.role] || db.rolesMeta.admin;

    document.getElementById('demoPageTitle').textContent = titles[currentPage] || 'Dashboard';
    document.getElementById('demoUserName').textContent = meta.name;
    document.getElementById('demoUserRole').textContent = meta.label;
    document.getElementById('demoAvatar').textContent = meta.initials;
    document.getElementById('demoRoleSelect').value = db.role;

    // Update sidebar active state & badges
    document.querySelectorAll('[data-nav]').forEach((a) => {
      a.classList.toggle('active', a.dataset.nav === currentPage);
    });
    const bIzin = document.getElementById('badgeIzin');
    const bLapor = document.getElementById('badgeLapor');
    const bWa = document.getElementById('badgeWa');
    if (bIzin) bIzin.textContent = db.izins.filter((i) => i.status === 'pending').length;
    if (bLapor) bLapor.textContent = db.pelanggarans.filter((p) => p.status === 'pending').length;
    if (bWa) bWa.textContent = db.waOutbox.filter((w) => w.status === 'pending').length;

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
      default: html = SimModulesA.renderDashboard(db);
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
      spmiChartInstance = new Chart(chartEl, {
        type: 'bar',
        data: {
          labels: ['Disiplin', 'Kasus BK', 'Jurnal/Prgkt', 'Utilisasi'],
          datasets: [
            { label: 'Realisasi (%)', data: [m.disiplin, m.bkPct, m.k1, m.util], backgroundColor: ['#10b981', '#4f46e5', '#f59e0b', '#64748b'], borderRadius: 8 },
            { label: 'Target (%)', data: [90, 95, 85, 50], backgroundColor: 'rgba(148,163,184,0.28)', borderRadius: 8 },
          ],
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, max: 100 } } },
      });
    }
  }

  const SimDemo = {
    go(page, sub) {
      currentPage = page;
      currentSub = sub || '';
      document.body.classList.remove('sim-drawer-open');
      render();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    },
    switchRole(role) {
      const db = SimStore.get();
      db.role = role;
      SimStore.save();
      if (role === 'asesor') currentPage = 'asesor';
      Swal.fire({ toast: true, icon: 'info', title: 'Peran aktif: ' + (db.rolesMeta[role]?.label || role) });
      render();
    },
    resetDemo() {
      Swal.fire({ icon: 'warning', title: 'Reset Data Demo?', text: 'Seluruh perubahan di browser ini akan dikembalikan ke data awal SMKN 1 Masbagik.', showCancelButton: true, confirmButtonText: 'Ya, Reset' }).then((r) => {
        if (r.isConfirmed) {
          SimStore.reset();
          currentPage = 'portal';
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
  };

  global.SimDemo = SimDemo;

  document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('simSidebarToggle');
    const backdrop = document.getElementById('simBackdrop');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        if (window.innerWidth < 992) document.body.classList.toggle('sim-drawer-open');
        else document.body.classList.toggle('sim-sidebar-collapsed');
      });
    }
    if (backdrop) backdrop.addEventListener('click', () => document.body.classList.remove('sim-drawer-open'));
    render();
  });
})(window);
