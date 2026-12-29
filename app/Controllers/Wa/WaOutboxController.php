<?php

declare(strict_types=1);

namespace App\Controllers\Wa;

use App\Controllers\BaseSimController;
use App\Libraries\WaQueueService;

class WaOutboxController extends BaseSimController
{
    public function index()
    {
        $rows = $this->db->table('wa_outbox')->orderBy('id', 'DESC')->limit(200)->get()->getResultArray();
        $cfg  = $this->db->table('presensi_pengaturan')->get()->getRowArray() ?? [];

        return view('wa/index', $this->viewData('Antrean WhatsApp (wa_outbox)', 'wa', [
            'rows' => $rows,
            'cfg'  => $cfg,
        ]));
    }

    public function process()
    {
        $wa  = new WaQueueService($this->db);
        $res = $wa->processBatch(25);
        return redirect()->to(site_url('wa'))->with(
            'success',
            "Antrean diproses: {$res['processed']} pesan ({$res['sent']} terkirim, {$res['failed']} gagal)."
        );
    }

    public function cronEndpoint()
    {
        $expected = trim((string) env('sim.cronToken', ''));
        $given    = trim((string) ($this->request->getGet('token') ?? $this->request->getHeaderLine('X-CRON-TOKEN')));
        if ($expected === '' || $given === '' || ! hash_equals($expected, $given)) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Token cron belum dikonfigurasi atau tidak valid.']);
        }
        $wa  = new WaQueueService($this->db);
        $res = $wa->processBatch(30);
        return $this->response->setJSON(['ok' => true, 'result' => $res]);
    }
}
