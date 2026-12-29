<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class CsvImporter
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    /**
     * @return array{headers:list<string>, mapping:array<string,int>, valid_rows:list<array<string,mixed>>, errors:list<array{line:int,reason:string}>}
     */
    public function preview(string $csvPath, string $type = 'siswa'): array
    {
        $fh = fopen($csvPath, 'rb');
        if (! $fh) {
            return ['headers' => [], 'mapping' => [], 'valid_rows' => [], 'errors' => [['line' => 0, 'reason' => 'Berkas CSV tidak dapat dibaca.']]];
        }

        $firstLine = fgets($fh);
        if ($firstLine === false) {
            fclose($fh);
            return ['headers' => [], 'mapping' => [], 'valid_rows' => [], 'errors' => [['line' => 1, 'reason' => 'Berkas CSV kosong.']]];
        }
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($fh);

        $rawHeaders = fgetcsv($fh, 0, $delimiter) ?: [];
        $headers    = array_map(static fn ($h): string => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h) ?? ''), $rawHeaders);

        $mapping = $this->detectMapping($headers, $type);

        $existingCodes = [];
        if ($type === 'siswa') {
            foreach ($this->db->table('siswa')->select('nis')->get()->getResultArray() as $r) {
                $existingCodes[strtolower((string) $r['nis'])] = true;
            }
        } else {
            foreach ($this->db->table('guru')->select('nip')->get()->getResultArray() as $r) {
                $existingCodes[strtolower((string) $r['nip'])] = true;
            }
        }

        $activeTa = $this->db->table('tahun_ajaran')->where('is_active', 1)->get()->getRowArray();
        $activeTaId = (int) ($activeTa['id'] ?? 1);
        $rombelMap = [];
        foreach ($this->db->table('rombel')->where('id_tahun_ajaran', $activeTaId)->get()->getResultArray() as $rb) {
            $rombelMap[strtolower(trim((string) $rb['nama_rombel']))] = (int) $rb['id'];
        }

        $valid  = [];
        $errors = [];
        $seen   = [];
        $lineNo = 1;

        while (($cols = fgetcsv($fh, 0, $delimiter)) !== false) {
            $lineNo++;
            if (count(array_filter($cols, static fn ($v): bool => trim((string) $v) !== '')) === 0) {
                continue;
            }
            $get = static fn (string $k): string => isset($mapping[$k]) ? trim((string) ($cols[$mapping[$k]] ?? '')) : '';

            if ($type === 'siswa') {
                $nama = $get('nama');
                $nis  = $get('nis');
                $nisn = $get('nisn') ?: ('009' . preg_replace('/\D/', '', $nis));
                $jk   = strtoupper(substr($get('jk') ?: 'L', 0, 1));
                $tgl  = $get('tgl_lahir') ?: '2009-01-01';
                $rb   = $get('rombel');
                $wa   = $get('no_wa');

                if ($nama === '' || $nis === '') {
                    $errors[] = ['line' => $lineNo, 'reason' => 'Nama atau NIS/NIPD kosong.'];
                    continue;
                }
                $key = strtolower($nis);
                if (isset($existingCodes[$key]) || isset($seen[$key])) {
                    $errors[] = ['line' => $lineNo, 'reason' => "NIS {$nis} sudah terdaftar / duplikat."];
                    continue;
                }
                $rombelId = $rombelMap[strtolower($rb)] ?? null;
                if ($rombelId === null) {
                    $errors[] = ['line' => $lineNo, 'reason' => "Rombel '{$rb}' tidak ditemukan pada Tahun Ajaran aktif."];
                    continue;
                }
                $seen[$key] = true;

                $valid[] = [
                    'nis'       => $nis,
                    'nisn'      => $nisn,
                    'nama'      => $nama,
                    'jk'        => in_array($jk, ['L', 'P'], true) ? $jk : 'L',
                    'tgl_lahir' => $tgl,
                    'no_wa_ortu'=> $wa,
                    'rombel'    => $rb,
                    'id_rombel' => $rombelId,
                ];
            } else {
                $nama = $get('nama');
                $nip  = $get('nip');
                if ($nama === '' || $nip === '') {
                    $errors[] = ['line' => $lineNo, 'reason' => 'Nama atau NIP/ID kosong.'];
                    continue;
                }
                $key = strtolower($nip);
                if (isset($existingCodes[$key]) || isset($seen[$key])) {
                    $errors[] = ['line' => $lineNo, 'reason' => "NIP {$nip} sudah terdaftar / duplikat."];
                    continue;
                }
                $seen[$key] = true;
                $valid[] = [
                    'nip'     => $nip,
                    'nama'    => $nama,
                    'jenis'   => $get('jenis') ?: 'Guru',
                    'jabatan' => $get('jabatan') ?: 'Guru Mapel',
                    'no_wa'   => $get('no_wa'),
                ];
            }
        }
        fclose($fh);

        return ['headers' => $headers, 'mapping' => $mapping, 'valid_rows' => $valid, 'errors' => $errors];
    }

    /**
     * @param list<array<string,mixed>> $validRows
     * @return array{inserted:int, skipped:int, errors:list<string>}
     */
    public function commit(array $validRows, string $type = 'siswa', int $taId = 1): array
    {
        $inserted = 0;
        $skipped  = 0;
        $errors   = [];
        $now      = date('Y-m-d H:i:s');

        foreach ($validRows as $row) {
            try {
                if ($type === 'siswa') {
                    $this->db->table('siswa')->insert([
                        'nis'          => $row['nis'],
                        'nisn'         => $row['nisn'],
                        'nama'         => $row['nama'],
                        'jk'           => $row['jk'] ?? 'L',
                        'tgl_lahir'    => $row['tgl_lahir'] ?? '2009-01-01',
                        'no_wa_ortu'   => $row['no_wa_ortu'] ?? '',
                        'id_rombel'    => (int) ($row['id_rombel'] ?? 1),
                        'status_pkl'   => 0,
                        'status_aktif' => 1,
                        'created_at'   => $now,
                    ]);
                } else {
                    $this->db->table('guru')->insert([
                        'nip'        => $row['nip'],
                        'nama'       => $row['nama'],
                        'jenis'      => $row['jenis'] ?? 'Guru',
                        'jabatan'    => $row['jabatan'] ?? 'Guru Mapel',
                        'no_wa'      => $row['no_wa'] ?? '',
                        'is_active'  => 1,
                        'created_at' => $now,
                    ]);
                }
                $inserted++;
            } catch (\Throwable $e) {
                $skipped++;
                $errors[] = $e->getMessage();
            }
        }

        return ['inserted' => $inserted, 'skipped' => $skipped, 'errors' => $errors];
    }

    /** @param list<string> $headers */
    private function detectMapping(array $headers, string $type): array
    {
        $aliases = $type === 'siswa' ? [
            'nama'      => ['nama', 'nama lengkap', 'nama siswa', 'peserta didik'],
            'nis'       => ['nis', 'nipd', 'no induk'],
            'nisn'      => ['nisn'],
            'jk'        => ['jk', 'jenis kelamin', 'l/p'],
            'tgl_lahir' => ['tanggal lahir', 'tgl lahir', 'tgl_lahir'],
            'rombel'    => ['rombel saat ini', 'rombel', 'kelas'],
            'no_wa'     => ['no wa ortu', 'no_wa_ortu', 'hp', 'no hp', 'telepon', 'wa'],
        ] : [
            'nama'    => ['nama', 'nama lengkap', 'nama guru'],
            'nip'     => ['nip', 'nuptk', 'id'],
            'jenis'   => ['jenis', 'kategori'],
            'jabatan' => ['jabatan', 'tugas'],
            'no_wa'   => ['no wa', 'no_wa', 'hp', 'telepon'],
        ];

        $map = [];
        foreach ($headers as $idx => $h) {
            $norm = strtolower(trim($h));
            foreach ($aliases as $field => $list) {
                if (! isset($map[$field]) && in_array($norm, $list, true)) {
                    $map[$field] = $idx;
                }
            }
        }
        return $map;
    }
}
