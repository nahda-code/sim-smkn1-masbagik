<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\AuthContext;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;
use Psr\Log\LoggerInterface;

abstract class BaseSimController extends BaseController
{
    protected BaseConnection $db;
    protected AuthContext $auth;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        $this->db   = Database::connect();
        $this->auth = new AuthContext($this->db);
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function viewData(string $title, string $activeMenu, array $data = []): array
    {
        $user  = $this->auth->currentUser();
        $roles = $this->auth->effectiveRoles($user);
        $ta    = $this->auth->activeTahunAjaran();

        $pendingLapor = (int) $this->db->table('bk_pelanggaran')
            ->where('id_tahun_ajaran', (int) $ta['id'])
            ->where('status_validasi', 'pending')
            ->countAllResults();

        $pendingIzin = (int) $this->db->table('presensi_izin')
            ->where('id_tahun_ajaran', (int) $ta['id'])
            ->where('status', 'pending')
            ->countAllResults();

        $pendingWa = (int) $this->db->table('wa_outbox')
            ->where('status', 'pending')
            ->countAllResults();

        return array_merge([
            'pageTitle'    => $title,
            'activeMenu'   => $activeMenu,
            'authUser'     => $user,
            'authRoles'    => $roles,
            'auth'         => $this->auth,
            'activeTa'     => $ta,
            'allTa'        => $this->auth->allTahunAjaran(),
            'isArchive'    => $this->auth->isArchiveMode(),
            'isAsesor'     => in_array('asesor', $roles, true),
            'navBadges'    => [
                'lapor' => $pendingLapor,
                'izin'  => $pendingIzin,
                'wa'    => $pendingWa,
            ],
        ], $data);
    }

    protected function denyForbidden(string $message = 'Anda tidak memiliki hak akses untuk tindakan ini.'): ResponseInterface
    {
        return $this->response->setStatusCode(403)->setBody($message);
    }
}
