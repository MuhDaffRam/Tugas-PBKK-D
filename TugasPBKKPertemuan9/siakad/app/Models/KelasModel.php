<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table         = 'kelas';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['mk_id', 'dosen_id', 'nama_kelas', 'jadwal', 'ruangan', 'kuota'];

    public function getAvailableClasses(): array
    {
        return $this->select('kelas.*, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks, dosen.nama AS nama_dosen, COUNT(frs_detail.id) AS terisi')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mk_id')
            ->join('dosen', 'dosen.id = kelas.dosen_id')
            ->join('frs_detail', 'frs_detail.kelas_id = kelas.id', 'left')
            ->groupBy('kelas.id')
            ->findAll();
    }

    public function getClassWithQuota(int $kelasId): ?array
    {
        return $this->select('kelas.*, mata_kuliah.kode_mk, mata_kuliah.nama_mk, mata_kuliah.sks, COUNT(frs_detail.id) AS terisi')
            ->join('mata_kuliah', 'mata_kuliah.id = kelas.mk_id')
            ->join('frs_detail', 'frs_detail.kelas_id = kelas.id', 'left')
            ->where('kelas.id', $kelasId)
            ->groupBy('kelas.id')
            ->first();
    }
}
