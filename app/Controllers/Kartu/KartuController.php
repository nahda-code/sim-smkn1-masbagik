<?php

declare(strict_types=1);

namespace App\Controllers\Kartu;

use App\Controllers\BaseSimController;
use App\Libraries\KartuService;

class KartuController extends BaseSimController
{
    public function index()
    {
        $svc  = new KartuService($this->db);
        $taId = (int) $this->auth->activeTahunAjaran()['id'];

        return view('kartu/index', $this->viewData('Cetak Kartu Warga CR80 (Code-128 & QR)', 'kartu', [
            'settings' => $svc->getSettings(),
            'siswa'    => $svc->buildCards('siswa'),
            'guru'     => $svc->buildCards('guru'),
            'rombels'  => $this->db->table('rombel')->where('id_tahun_ajaran', $taId)->orderBy('nama_rombel', 'ASC')->get()->getResultArray(),
        ]));
    }

    public function printCards()
    {
        $svc      = new KartuService($this->db);
        $type     = (string) ($this->request->getGet('type') ?: 'siswa');
        $codeMode = (string) ($this->request->getGet('code_mode') ?: 'both');
        $sideMode = (string) ($this->request->getGet('side_mode') ?: 'duplex');
        $rombelId = ((int) $this->request->getGet('rombel')) ?: null;
        $rawIds   = $this->request->getGet('ids');
        $ids      = [];
        if (is_array($rawIds)) {
            $ids = array_values(array_filter(array_map('intval', $rawIds)));
        } elseif (is_string($rawIds) && trim($rawIds) !== '') {
            $ids = array_values(array_filter(array_map('intval', explode(',', $rawIds))));
        }

        return view('kartu/print_cr80', [
            'cards'    => $svc->buildCards($type, $ids, $rombelId),
            'settings' => $svc->getSettings(),
            'codeMode' => $codeMode,
            'sideMode' => $sideMode,
            'activeTa' => $this->auth->activeTahunAjaran(),
        ]);
    }
}
