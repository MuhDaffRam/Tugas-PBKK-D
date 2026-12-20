<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;
use App\Models\ProdiModel;
use App\Models\UserModel;

class MasterController extends BaseController
{
    public function index(): string
    {
        return view('admin/master', [
            'title'     => 'Kelola Master Akademik — SIAKAD',
            'prodi'     => (new ProdiModel())->findAll(),
            'dosen'     => (new DosenModel())->findAll(),
            'matkul'    => (new MataKuliahModel())->findAll(),
            'kelas'     => (new KelasModel())->getAvailableClasses(),
            'mahasiswa' => (new MahasiswaModel())->findAll(),
        ]);
    }

    public function storeProdi()
    {
        (new ProdiModel())->insert([
            'kode_prodi' => strtoupper(trim((string) $this->request->getPost('kode_prodi'))),
            'nama_prodi' => trim((string) $this->request->getPost('nama_prodi')),
        ]);
        return redirect()->to('/admin/master')->with('success', 'Program studi ditambahkan.');
    }

    public function storeMatkul()
    {
        (new MataKuliahModel())->insert([
            'kode_mk'  => strtoupper(trim((string) $this->request->getPost('kode_mk'))),
            'nama_mk'  => trim((string) $this->request->getPost('nama_mk')),
            'sks'      => (int) $this->request->getPost('sks'),
            'semester' => (int) $this->request->getPost('semester'),
            'prodi_id' => (int) $this->request->getPost('prodi_id'),
        ]);
        return redirect()->to('/admin/master')->with('success', 'Mata kuliah ditambahkan.');
    }

    public function storeKelas()
    {
        (new KelasModel())->insert([
            'mk_id'      => (int) $this->request->getPost('mk_id'),
            'dosen_id'   => (int) $this->request->getPost('dosen_id'),
            'nama_kelas' => trim((string) $this->request->getPost('nama_kelas')),
            'jadwal'     => trim((string) $this->request->getPost('jadwal')),
            'ruangan'    => trim((string) $this->request->getPost('ruangan')),
            'kuota'      => (int) $this->request->getPost('kuota'),
        ]);
        return redirect()->to('/admin/master')->with('success', 'Kelas baru dibuka.');
    }

    public function storeMahasiswa()
    {
        $nrp = trim((string) $this->request->getPost('nrp'));
        $userId = (new UserModel())->insert([
            'username'      => $nrp,
            'password_hash' => password_hash('mhs123', PASSWORD_DEFAULT),
            'role'          => 'mahasiswa',
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        (new MahasiswaModel())->insert([
            'user_id'        => $userId,
            'nrp'            => $nrp,
            'nama'           => trim((string) $this->request->getPost('nama')),
            'prodi_id'       => (int) $this->request->getPost('prodi_id'),
            'dosen_wali_id'  => (int) $this->request->getPost('dosen_wali_id'),
            'semester_aktif' => (int) ($this->request->getPost('semester_aktif') ?: 1),
            'batas_sks'      => 24,
        ]);

        return redirect()->to('/admin/master')->with('success', "Mahasiswa {$nrp} berhasil dibuat (password default: mhs123).");
    }
}
