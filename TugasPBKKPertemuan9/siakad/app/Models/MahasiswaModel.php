<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['user_id', 'nrp', 'nama', 'prodi_id', 'dosen_wali_id', 'semester_aktif', 'batas_sks'];

    public function getWithRelations(int $userId): ?array
    {
        return $this->select('mahasiswa.*, prodi.nama_prodi, dosen.nama AS nama_dosen_wali')
            ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
            ->join('dosen', 'dosen.id = mahasiswa.dosen_wali_id', 'left')
            ->where('mahasiswa.user_id', $userId)
            ->first();
    }
}
