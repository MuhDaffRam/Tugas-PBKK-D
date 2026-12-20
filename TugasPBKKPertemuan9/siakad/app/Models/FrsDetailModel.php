<?php

namespace App\Models;

use CodeIgniter\Model;

class FrsDetailModel extends Model
{
    protected $table         = 'frs_detail';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['mahasiswa_id', 'kelas_id', 'semester', 'nilai_angka', 'nilai_huruf', 'bobot_mutu'];

    public static function konversiNilai(float $nilai): array
    {
        return match (true) {
            $nilai >= 86 => ['huruf' => 'A',  'bobot' => 4.00],
            $nilai >= 76 => ['huruf' => 'AB', 'bobot' => 3.50],
            $nilai >= 66 => ['huruf' => 'B',  'bobot' => 3.00],
            $nilai >= 61 => ['huruf' => 'BC', 'bobot' => 2.50],
            $nilai >= 56 => ['huruf' => 'C',  'bobot' => 2.00],
            $nilai >= 41 => ['huruf' => 'D',  'bobot' => 1.00],
            default      => ['huruf' => 'E',  'bobot' => 0.00],
        };
    }

    public function getTotalSksSemester(int $mahasiswaId, int $semester): int
    {
        $row = $this->selectSum('mata_kuliah.sks', 'total_sks')
            ->join('kelas', 'kelas.id = frs_detail.kelas_id')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mk_id')
            ->where('frs_detail.mahasiswa_id', $mahasiswaId)
            ->where('frs_detail.semester', $semester)
            ->first();

        return (int) ($row['total_sks'] ?? 0);
    }

    public function getTranscript(int $mahasiswaId): array
    {
        return $this->select('frs_detail.*, kelas.nama_kelas, kelas.jadwal, kelas.ruangan, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks, dosen.nama AS nama_dosen')
            ->join('kelas', 'kelas.id = frs_detail.kelas_id')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mk_id')
            ->join('dosen', 'dosen.id = kelas.dosen_id')
            ->where('frs_detail.mahasiswa_id', $mahasiswaId)
            ->orderBy('frs_detail.semester', 'ASC')
            ->findAll();
    }

    public function getIpk(int $mahasiswaId): float
    {
        $rows = $this->getTranscript($mahasiswaId);
        $totalSks = 0;
        $totalMutu = 0.0;

        foreach ($rows as $row) {
            if ($row['bobot_mutu'] !== null) {
                $sks = (int) $row['sks'];
                $totalSks += $sks;
                $totalMutu += $sks * (float) $row['bobot_mutu'];
            }
        }

        return $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0.00;
    }
}
