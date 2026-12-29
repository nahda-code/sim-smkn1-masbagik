<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

class ProtectedUploadService
{
    public const ALLOWED_BUCKETS = ['izin', 'lapor', 'perangkat', 'piagam', 'surat', 'spmi', 'foto', 'jurnal'];

    private const MIME_BY_EXT = [
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
        'webp' => ['image/webp'],
        'pdf'  => ['application/pdf'],
        'doc'  => ['application/msword', 'application/octet-stream'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
    ];

    public function validateContentMime(string $tempPath, string $ext): string
    {
        $ext = strtolower(trim($ext));
        if (! isset(self::MIME_BY_EXT[$ext])) {
            throw new RuntimeException('Format berkas tidak didukung.');
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = (string) ($finfo->file($tempPath) ?: '');
        if (! in_array($realMime, self::MIME_BY_EXT[$ext], true)) {
            throw new RuntimeException("Isi berkas tidak sesuai format .{$ext} (terdeteksi {$realMime}).");
        }
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) && @getimagesize($tempPath) === false) {
            throw new RuntimeException('Berkas gambar rusak atau bukan gambar valid.');
        }
        return $realMime;
    }

    public function store(
        UploadedFile $file,
        string $bucket,
        array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
        int $maxKb = 4096
    ): string {
        if (! in_array($bucket, self::ALLOWED_BUCKETS, true)) {
            throw new RuntimeException('Direktori unggahan tidak diizinkan.');
        }
        if (! $file->isValid() || $file->hasMoved()) {
            throw new RuntimeException('Berkas unggahan tidak valid.');
        }

        $ext = strtolower((string) $file->getClientExtension());
        if (! in_array($ext, $allowedExtensions, true)) {
            throw new RuntimeException('Format berkas tidak didukung. Gunakan: ' . implode(', ', $allowedExtensions));
        }

        if ($file->getSizeByUnit('kb') > $maxKb) {
            throw new RuntimeException("Ukuran berkas melebihi batas {$maxKb} KB.");
        }

        // Magic-byte & real MIME check (prevents HTML/SVG disguised as .jpg)
        $this->validateContentMime((string) $file->getTempName(), $ext);

        $dir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . $bucket;
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $name = date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $file->move($dir, $name);

        return $bucket . '/' . $name;
    }

    public function resolveAbsolutePath(string $relativePath): ?string
    {
        $clean = ltrim(str_replace(['\\', '..'], ['/', ''], $relativePath), '/');
        $parts = explode('/', $clean, 2);
        if (count($parts) !== 2 || ! in_array($parts[0], self::ALLOWED_BUCKETS, true)) {
            return null;
        }
        $full = realpath(WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . $clean);
        $base = realpath(WRITEPATH . 'uploads');
        if (! $full || ! $base || ! str_starts_with($full, $base . DIRECTORY_SEPARATOR)) {
            return null;
        }
        return is_file($full) ? $full : null;
    }
}
