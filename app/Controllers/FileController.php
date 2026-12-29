<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\ProtectedUploadService;

class FileController extends BaseSimController
{
    public function show(string $bucket, string $filename)
    {
        $svc  = new ProtectedUploadService();
        $path = $svc->resolveAbsolutePath($bucket . '/' . $filename);
        if (! $path) {
            return $this->response->setStatusCode(404)->setBody('Berkas bukti tidak ditemukan.');
        }

        // Proteksi ekstra: berkas surat panggilan hanya untuk BK/Kesiswaan/Admin/Kepsek/Asesor
        if ($bucket === 'surat' && ! $this->auth->hasAnyRole(['bk', 'kesiswaan', 'admin', 'kepsek', 'tpmps', 'asesor'])) {
            return $this->denyForbidden('Anda tidak berhak membuka berkas surat panggilan.');
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($path) . '"')
            ->setBody((string) file_get_contents($path));
    }
}
