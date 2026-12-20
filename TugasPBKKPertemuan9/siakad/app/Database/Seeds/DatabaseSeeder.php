<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insertBatch([
            ['username' => 'admin', 'password_hash' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin', 'created_at' => $now],
            ['username' => 'dosen01', 'password_hash' => password_hash('dosen123', PASSWORD_DEFAULT), 'role' => 'dosen', 'created_at' => $now],
            ['username' => '5025241216', 'password_hash' => password_hash('daffa123', PASSWORD_DEFAULT), 'role' => 'mahasiswa', 'created_at' => $now],
        ]);

        $this->db->table('prodi')->insertBatch([
            ['kode_prodi' => 'IF', 'nama_prodi' => 'Teknik Informatika'],
            ['kode_prodi' => 'SI', 'nama_prodi' => 'Sistem Informasi'],
        ]);

        $this->db->table('dosen')->insert([
            'user_id'  => 2,
            'nip'      => '198705142015041001',
            'nama'     => 'Dr. Budi Hartono, S.Kom., M.T.',
            'prodi_id' => 1,
        ]);

        $this->db->table('mahasiswa')->insert([
            'user_id'        => 3,
            'nrp'            => '5025241216',
            'nama'           => 'Muhammad Daffa Ramadhan',
            'prodi_id'       => 1,
            'dosen_wali_id'  => 1,
            'semester_aktif' => 4,
            'batas_sks'      => 24,
        ]);

        $this->db->table('mata_kuliah')->insertBatch([
            ['kode_mk' => 'EF234501', 'nama_mk' => 'Pemrograman Berbasis Kerangka Kerja', 'sks' => 3, 'semester' => 4, 'prodi_id' => 1],
            ['kode_mk' => 'EF234402', 'nama_mk' => 'Basis Data Lanjut', 'sks' => 3, 'semester' => 4, 'prodi_id' => 1],
            ['kode_mk' => 'EF234303', 'nama_mk' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'semester' => 4, 'prodi_id' => 1],
            ['kode_mk' => 'EF234204', 'nama_mk' => 'Jaringan Komputer', 'sks' => 3, 'semester' => 4, 'prodi_id' => 1],
        ]);

        $this->db->table('kelas')->insertBatch([
            ['mk_id' => 1, 'dosen_id' => 1, 'nama_kelas' => 'PBKK-D', 'jadwal' => 'Senin 08:00–10:30', 'ruangan' => 'IF-105', 'kuota' => 40],
            ['mk_id' => 2, 'dosen_id' => 1, 'nama_kelas' => 'BDL-A', 'jadwal' => 'Selasa 10:30–13:00', 'ruangan' => 'IF-202', 'kuota' => 35],
            ['mk_id' => 3, 'dosen_id' => 1, 'nama_kelas' => 'RPL-B', 'jadwal' => 'Rabu 13:30–16:00', 'ruangan' => 'IF-108', 'kuota' => 40],
            ['mk_id' => 4, 'dosen_id' => 1, 'nama_kelas' => 'JARKOM-C', 'jadwal' => 'Kamis 08:00–10:30', 'ruangan' => 'IF-301', 'kuota' => 30],
        ]);

        $this->db->table('frs_detail')->insert([
            'mahasiswa_id' => 1,
            'kelas_id'     => 1,
            'semester'     => 4,
            'nilai_angka'  => 90.00,
            'nilai_huruf'  => 'A',
            'bobot_mutu'   => 4.00,
        ]);
    }
}
