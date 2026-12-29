<?php

declare(strict_types=1);

namespace App\Controllers\Spmi;

use App\Controllers\BaseSimController;
use App\Libraries\ProtectedUploadService;
use App\Libraries\SpmiMetricsService;

class SpmiController extends BaseSimController
{
    public function index()
    {
        $taId  = (int) $this->auth->activeTahunAjaran()['id'];
        $stage = (string) ($this->request->getGet('stage') ?: 'p2');
        $from  = (string) ($this->request->getGet('from') ?: '');
        $to    = (string) ($this->request->getGet('to') ?: '');

        $svc    = new SpmiMetricsService($this->db);
        $report = $svc->computeAll($taId, $from ?: null, $to ?: null);

        return view('spmi/index', $this->viewData('Portal SPMI & Akreditasi BAN-PDM (Siklus PPEPP)', 'spmi', [
            'stage'    => $stage,
            'from'     => $from,
            'to'       => $to,
            'report'   => $report,
            'standars' => $this->db->table('spmi_standar')->where('id_tahun_ajaran', $taId)->orderBy('komponen', 'ASC')->get()->getResultArray(),
            'dokumens' => $this->db->table('spmi_dokumen_bukti')->where('id_tahun_ajaran', $taId)->orderBy('id', 'DESC')->get()->getResultArray(),
            'audits'   => $this->db->table('spmi_audit_tindak_lanjut a')
                ->select('a.*, i.kode_indikator, i.nama_indikator')
                ->join('spmi_indikator i', 'i.id = a.id_indikator', 'left')
                ->where('a.id_tahun_ajaran', $taId)
                ->orderBy('a.id', 'DESC')
                ->get()->getResultArray(),
            'canApproveKepsek' => $this->auth->hasAnyRole(['kepsek', 'admin']),
        ]));
    }

    public function asesor()
    {
        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $from = (string) ($this->request->getGet('from') ?: date('Y-m-01'));
        $to   = (string) ($this->request->getGet('to') ?: date('Y-m-d'));

        $svc    = new SpmiMetricsService($this->db);
        $report = $svc->computeAll($taId, $from, $to);

        return view('spmi/asesor', $this->viewData('Mode Visitasi Asesor BAN-PDM (100% Read-Only)', 'spmi_asesor', [
            'from'     => $from,
            'to'       => $to,
            'report'   => $report,
            'dokumens' => $this->db->table('spmi_dokumen_bukti')->where('id_tahun_ajaran', $taId)->orderBy('id', 'DESC')->get()->getResultArray(),
        ]));
    }

    public function drilldown(string $metricKey)
    {
        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $from = (string) ($this->request->getGet('from') ?: '');
        $to   = (string) ($this->request->getGet('to') ?: '');

        $svc  = new SpmiMetricsService($this->db);
        $data = $svc->drilldown($metricKey, $taId, $from ?: null, $to ?: null);

        return view('spmi/drilldown', $this->viewData($data['title'], $this->auth->currentUser()['role'] === 'asesor' ? 'spmi_asesor' : 'spmi', [
            'drill'     => $data,
            'metricKey' => $metricKey,
            'from'      => $from,
            'to'        => $to,
        ]));
    }

    public function storeStandar()
    {
        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $id   = (int) $this->request->getPost('id');
        $data = [
            'komponen'     => (string) ($this->request->getPost('komponen') ?: 'K1'),
            'kode_standar' => strtoupper(trim((string) $this->request->getPost('kode_standar'))),
            'nama_standar' => trim((string) $this->request->getPost('nama_standar')),
            'target_mutu'  => trim((string) $this->request->getPost('target_mutu')),
            'deskripsi'    => trim((string) $this->request->getPost('deskripsi')),
        ];
        if ($id > 0) {
            $this->db->table('spmi_standar')->where('id', $id)->update($data);
            return redirect()->to(site_url('spmi?stage=p1'))->with('success', 'Standar mutu P1 berhasil diperbarui.');
        }
        $this->db->table('spmi_standar')->insert($data + ['id_tahun_ajaran' => $taId]);
        return redirect()->to(site_url('spmi?stage=p1'))->with('success', 'Standar mutu P1 Penetapan berhasil disimpan.');
    }

    public function storeDokumen()
    {
        $taId     = (int) $this->auth->activeTahunAjaran()['id'];
        $id       = (int) $this->request->getPost('id');
        $filePath = null;
        $file     = $this->request->getFile('file_dokumen');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            try {
                $filePath = (new ProtectedUploadService())->store($file, 'spmi', ['pdf', 'doc', 'docx', 'jpg', 'png'], 8192);
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', $e->getMessage());
            }
        }
        if ($id > 0) {
            $upd = [
                'kategori'      => (string) ($this->request->getPost('kategori') ?: 'SOP'),
                'judul_dokumen' => trim((string) $this->request->getPost('judul_dokumen')),
                'nomor_dokumen' => trim((string) $this->request->getPost('nomor_dokumen')),
            ];
            if ($filePath !== null) {
                $upd['file_path'] = $filePath;
            }
            $this->db->table('spmi_dokumen_bukti')->where('id', $id)->update($upd);
            return redirect()->to(site_url('spmi?stage=p2'))->with('success', 'Dokumen kebijakan berhasil diperbarui.');
        }

        $dokInd = $this->db->table('spmi_indikator')->where('metric_key', 'spmi_dokumen_count')->get()->getRowArray();
        $this->db->table('spmi_dokumen_bukti')->insert([
            'id_tahun_ajaran' => $taId,
            'id_indikator'    => (int) ($dokInd['id'] ?? 3),
            'kategori'        => (string) ($this->request->getPost('kategori') ?: 'SOP'),
            'judul_dokumen'   => trim((string) $this->request->getPost('judul_dokumen')),
            'nomor_dokumen'   => trim((string) $this->request->getPost('nomor_dokumen')),
            'file_path'       => $filePath,
            'status'          => 'disahkan',
            'uploaded_by'     => (int) ($this->auth->currentUser()['id'] ?? 0),
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to(site_url('spmi?stage=p2'))->with('success', 'Dokumen statis KSP/SK/SOP berhasil diarsipkan.');
    }

    public function storeAuditRtl()
    {
        $taId  = (int) $this->auth->activeTahunAjaran()['id'];
        $id    = (int) $this->request->getPost('id');
        $indId = (int) $this->request->getPost('id_indikator');

        if ($id > 0) {
            $this->db->table('spmi_audit_tindak_lanjut')->where('id', $id)->update([
                'id_indikator'          => $indId,
                'temuan'                => trim((string) $this->request->getPost('temuan')),
                'rencana_tindak_lanjut' => trim((string) $this->request->getPost('rencana_tindak_lanjut')),
                'pic_nama'              => trim((string) $this->request->getPost('pic_nama')),
                'tenggat'               => (string) ($this->request->getPost('tenggat') ?: date('Y-m-d', strtotime('+14 days'))),
            ]);
            return redirect()->to(site_url('spmi?stage=p3'))->with('success', 'Temuan AMI & RTL berhasil diperbarui.');
        }

        $live  = (new SpmiMetricsService($this->db))->computeAll($taId);
        $real  = 0.0;
        $targ  = 0.0;
        foreach ($live['indikators'] as $ind) {
            if ((int) $ind['id'] === $indId) {
                $real = (float) $ind['live_value'];
                $targ = (float) $ind['target_nilai'];
                break;
            }
        }

        $this->db->table('spmi_audit_tindak_lanjut')->insert([
            'id_tahun_ajaran'       => $taId,
            'id_indikator'          => $indId,
            'tahap'                 => (string) ($this->request->getPost('tahap') ?: 'RTL'),
            'realisasi_snapshot'    => $real,
            'target_snapshot'       => $targ,
            'temuan'                => trim((string) $this->request->getPost('temuan')),
            'rencana_tindak_lanjut' => trim((string) $this->request->getPost('rencana_tindak_lanjut')),
            'pic_nama'              => trim((string) $this->request->getPost('pic_nama')),
            'tenggat'               => (string) ($this->request->getPost('tenggat') ?: date('Y-m-d', strtotime('+14 days'))),
            'status'                => 'proses',
            'disahkan_kepsek'       => 0,
            'created_at'            => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to(site_url('spmi?stage=p3'))->with('success', 'Temuan AMI & Rencana Tindak Lanjut (RTL) tersimpan.');
    }

    public function approveKepsek(int $id)
    {
        $this->db->table('spmi_audit_tindak_lanjut')->where('id', $id)->update([
            'disahkan_kepsek' => 1,
            'disahkan_at'     => date('Y-m-d H:i:s'),
            'status'          => 'selesai',
        ]);
        return redirect()->to(site_url('spmi?stage=p3'))->with('success', 'Rencana tindak lanjut & peningkatan mutu disahkan Kepala Sekolah.');
    }
}
