<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class WaQueueService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    public function normalizePhone(string $phone): string
    {
        $clean = preg_replace('/[^0-9]/', '', $phone) ?? '';
        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }
        return $clean;
    }

    public function enqueue(
        string $phone,
        string $message,
        string $category,
        ?int $refId = null,
        ?string $recipientName = null
    ): int {
        $phone = trim($phone);
        if ($phone === '') {
            return 0;
        }

        $this->db->table('wa_outbox')->insert([
            'tujuan'        => $phone,
            'nama_penerima' => $recipientName,
            'kategori'      => $category,
            'pesan'         => $message,
            'ref_id'        => $refId,
            'status'        => 'pending',
            'attempts'      => 0,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->insertID();
    }

    /**
     * Validasi URL gateway WA agar hanya http/https ke host publik (anti-SSRF).
     */
    public function isSafeGatewayUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            return false;
        }
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host   = strtolower((string) ($parts['host'] ?? ''));
        if (! in_array($scheme, ['http', 'https'], true) || $host === '' || $host === 'localhost') {
            return false;
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        }
        $ips = @gethostbynamel($host);
        if (! is_array($ips) || $ips === []) {
            return false;
        }
        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return false;
            }
        }
        return true;
    }

    /**
     * Memproses antrean pesan WA asinkron secara bertahap (mendukung mode simulasi & REST API Fonnte/Wablas/WAHA).
     *
     * @return array{processed:int, sent:int, failed:int}
     */
    public function processBatch(int $limit = 20): array
    {
        $cfg = $this->db->table('presensi_pengaturan')->get()->getRowArray() ?? [];
        $simMode  = (int) ($cfg['wa_simulation_mode'] ?? 1) === 1;
        $apiUrl   = trim((string) ($cfg['wa_api_url'] ?? ''));
        $apiToken = trim((string) ($cfg['wa_api_token'] ?? ''));

        $items = $this->db->table('wa_outbox')
            ->where('status', 'pending')
            ->orderBy('id', 'ASC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        $processed = 0;
        $sent      = 0;
        $failed    = 0;

        foreach ($items as $item) {
            // Klaim atomik mencegah cron paralel mengirim pesan yang sama dua kali
            $this->db->table('wa_outbox')
                ->where('id', $item['id'])
                ->where('status', 'pending')
                ->update(['status' => 'processing']);
            if ($this->db->affectedRows() === 0) {
                continue;
            }
            $processed++;

            $ok  = false;
            $err = null;

            if ($simMode || $apiUrl === '' || $apiToken === '') {
                $ok = true;
            } elseif (! $this->isSafeGatewayUrl($apiUrl)) {
                $err = 'URL gateway WA ditolak (harus http/https ke host publik).';
            } else {
                $ch = curl_init($apiUrl);
                if ($ch !== false) {
                    $payload = http_build_query([
                        'target'  => $this->normalizePhone((string) $item['tujuan']),
                        'message' => (string) $item['pesan'],
                    ]);
                    curl_setopt_array($ch, [
                        CURLOPT_POST           => true,
                        CURLOPT_POSTFIELDS     => $payload,
                        CURLOPT_HTTPHEADER     => ['Authorization: ' . $apiToken],
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_TIMEOUT        => 8,
                        CURLOPT_FOLLOWLOCATION => false,
                    ]);
                    $resp = curl_exec($ch);
                    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    $cErr = curl_error($ch);
                    curl_close($ch);

                    if ($resp !== false && $code >= 200 && $code < 300) {
                        $ok = true;
                    } else {
                        $err = $cErr !== '' ? $cErr : "HTTP {$code}";
                    }
                }
            }

            $attempts = (int) $item['attempts'] + 1;
            $this->db->table('wa_outbox')->where('id', $item['id'])->update([
                'status'     => $ok ? 'sent' : ($attempts >= 3 ? 'failed' : 'pending'),
                'attempts'   => $attempts,
                'last_error' => $err,
                'sent_at'    => $ok ? date('Y-m-d H:i:s') : null,
            ]);

            if ($ok) {
                $sent++;
            } else {
                $failed++;
            }
        }

        return ['processed' => $processed, 'sent' => $sent, 'failed' => $failed];
    }
}
