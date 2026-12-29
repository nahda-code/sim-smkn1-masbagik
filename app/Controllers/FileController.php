<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\ProtectedUploadService;

class FileController extends BaseSimController
{
    public function show(string $bucket, string $filename)
    {
        $bucketAllowedRoles = [
            'surat'     => ['bk', 'kesiswaan', 'admin', 'kepsek', 'tpmps', 'asesor'],
            'izin'      => ['admin', 'piket', 'wali_kelas', 'guru_wali', 'kesiswaan', 'bk', 'kepsek', 'tpmps', 'asesor'],
            'lapor'     => ['admin', 'wali_kelas', 'guru_wali', 'kesiswaan', 'bk', 'kepsek', 'tpmps', 'asesor', 'guru'],
            'perangkat' => ['admin', 'waka_kurikulum', 'kepsek', 'tpmps', 'guru', 'asesor'],
            'jurnal'    => ['admin', 'waka_kurikulum', 'kepsek', 'tpmps', 'guru', 'asesor'],
            'spmi'      => ['admin', 'tpmps', 'kepsek', 'waka_kurikulum', 'asesor'],
            'piagam'    => ['admin', 'kesiswaan', 'bk', 'wali_kelas', 'guru_wali', 'kepsek', 'tpmps', 'asesor', 'guru'],
            'foto'      => ['admin', 'piket', 'wali_kelas', 'guru_wali', 'kesiswaan', 'bk', 'waka_kurikulum', 'sarpras', 'perpus', 'kepsek', 'tpmps', 'asesor', 'guru'],
        ];

        if (! isset($bucketAllowedRoles[$bucket]) || ! $this->auth->hasAnyRole($bucketAllowedRoles[$bucket])) {
            return $this->denyForbidden('Peran Anda tidak memiliki izin mengakses berkas pada direktori ini.');
        }

        $svc  = new ProtectedUploadService();
        $path = $svc->resolveAbsolutePath($bucket . '/' . $filename);
        if (! $path) {
            return $this->response->setStatusCode(404)->setBody('Berkas bukti tidak ditemukan.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = (string) ($finfo->file($path) ?: 'application/octet-stream');
        $safeInline = in_array($mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true);
        $disposition = $safeInline ? 'inline' : 'attachment';

        return $this->response
            ->setHeader('Content-Type', $safeInline ? $mime : 'application/octet-stream')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Content-Disposition', $disposition . '; filename="' . basename($path) . '"')
            ->setBody((string) file_get_contents($path));
    }
}
