<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class KartuService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    /**
     * @param list<int> $ids
     * @return list<array<string,mixed>>
     */
    public function buildCards(string $type = 'siswa', array $ids = [], ?int $rombelId = null): array
    {
        $cards = [];
        if ($type === 'siswa') {
            $builder = $this->db->table('siswa s')
                ->select('s.*, r.nama_rombel, j.nama_jurusan')
                ->join('rombel r', 'r.id = s.id_rombel', 'left')
                ->join('jurusan j', 'j.id = r.id_jurusan', 'left')
                ->where('s.status_aktif', 1)
                ->orderBy('r.nama_rombel', 'ASC')
                ->orderBy('s.nama', 'ASC');

            if ($ids !== []) {
                $builder->whereIn('s.id', $ids);
            }
            if ($rombelId) {
                $builder->where('s.id_rombel', $rombelId);
            }
            foreach ($builder->get()->getResultArray() as $r) {
                $cards[] = [
                    'id'          => (int) $r['id'],
                    'nama'        => (string) $r['nama'],
                    'badge_label' => 'KARTU PELAJAR',
                    'theme_class' => 'cr80-siswa',
                    'scan_code'   => (string) $r['nis'],
                    'line1'       => 'NIS / NISN: ' . $r['nis'] . ' / ' . $r['nisn'],
                    'line2'       => 'Kelas: ' . ($r['nama_rombel'] ?? '-'),
                    'line3'       => (string) ($r['nama_jurusan'] ?? 'SMKN 1 Masbagik'),
                    'foto'        => $r['foto'] ?? null,
                ];
            }
        } else {
            $builder = $this->db->table('guru')->where('is_active', 1)->orderBy('nama', 'ASC');
            if ($ids !== []) {
                $builder->whereIn('id', $ids);
            }
            foreach ($builder->get()->getResultArray() as $g) {
                $isStaf = strtolower((string) ($g['jenis'] ?? 'Guru')) === 'staf';
                $cards[] = [
                    'id'          => (int) $g['id'],
                    'nama'        => (string) $g['nama'],
                    'badge_label' => $isStaf ? 'KARTU STAF' : 'KARTU PENDIDIK',
                    'theme_class' => $isStaf ? 'cr80-staf' : 'cr80-guru',
                    'scan_code'   => (string) $g['nip'],
                    'line1'       => 'NIP / ID: ' . $g['nip'],
                    'line2'       => 'Status: ' . ($g['jenis'] ?? 'Guru'),
                    'line3'       => (string) ($g['jabatan'] ?? 'SMKN 1 Masbagik'),
                    'foto'        => $g['foto'] ?? null,
                ];
            }
        }

        return $cards;
    }

    public function getSettings(): array
    {
        return $this->db->table('kartu_pengaturan')->get()->getRowArray() ?? [
            'nama_sekolah'      => 'SMK NEGERI 1 MASBAGIK',
            'alamat_sekolah'    => 'Jl. Raya Masbagik - Selong, Lombok Timur, NTB',
            'masa_berlaku'      => 'Berlaku Selama Aktif',
            'catatan_belakang'  => 'Kartu identitas resmi warga SMKN 1 Masbagik.',
            'default_code_mode' => 'both',
            'default_side_mode' => 'duplex',
        ];
    }
}
