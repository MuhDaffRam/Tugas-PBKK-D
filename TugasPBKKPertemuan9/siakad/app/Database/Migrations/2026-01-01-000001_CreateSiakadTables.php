<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSiakadTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'username'      => ['type' => 'VARCHAR', 'constraint' => 60, 'unique' => true],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'ENUM', 'constraint' => ['admin', 'dosen', 'mahasiswa']],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_prodi' => ['type' => 'VARCHAR', 'constraint' => 10, 'unique' => true],
            'nama_prodi' => ['type' => 'VARCHAR', 'constraint' => 100],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('prodi', true);

        $this->forge->addField([
            'id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nip'      => ['type' => 'VARCHAR', 'constraint' => 25, 'unique' => true],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'prodi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('prodi_id', 'prodi', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('dosen', true);

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nrp'            => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama'           => ['type' => 'VARCHAR', 'constraint' => 100],
            'prodi_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'dosen_wali_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'semester_aktif' => ['type' => 'INT', 'constraint' => 2, 'default' => 4],
            'batas_sks'      => ['type' => 'INT', 'constraint' => 2, 'default' => 24],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('prodi_id', 'prodi', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('mahasiswa', true);

        $this->forge->addField([
            'id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_mk'  => ['type' => 'VARCHAR', 'constraint' => 15, 'unique' => true],
            'nama_mk'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'sks'      => ['type' => 'INT', 'constraint' => 2],
            'semester' => ['type' => 'INT', 'constraint' => 2],
            'prodi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('prodi_id', 'prodi', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('mata_kuliah', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'mk_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'dosen_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama_kelas' => ['type' => 'VARCHAR', 'constraint' => 20],
            'jadwal'     => ['type' => 'VARCHAR', 'constraint' => 60],
            'ruangan'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'kuota'      => ['type' => 'INT', 'constraint' => 4, 'default' => 40],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('mk_id', 'mata_kuliah', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('dosen_id', 'dosen', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kelas', true);

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'mahasiswa_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kelas_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'semester'     => ['type' => 'INT', 'constraint' => 2],
            'nilai_angka'  => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'nilai_huruf'  => ['type' => 'VARCHAR', 'constraint' => 3, 'null' => true],
            'bobot_mutu'   => ['type' => 'DECIMAL', 'constraint' => '3,2', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('mahasiswa_id', 'mahasiswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kelas_id', 'kelas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('frs_detail', true);
    }

    public function down()
    {
        $this->forge->dropTable('frs_detail', true);
        $this->forge->dropTable('kelas', true);
        $this->forge->dropTable('mata_kuliah', true);
        $this->forge->dropTable('mahasiswa', true);
        $this->forge->dropTable('dosen', true);
        $this->forge->dropTable('prodi', true);
        $this->forge->dropTable('users', true);
    }
}
