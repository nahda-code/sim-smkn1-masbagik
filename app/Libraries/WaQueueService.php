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

        $sent   = 0;
        $failed = 0;

        foreach ($items as $item) {
            $ok  = false;
            $err = null;

            if ($simMode || $apiUrl === '' || $apiToken === '') {
                $ok = true;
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

        return ['processed' => count($items), 'sent' => $sent, 'failed' => $failed];
    }
}
