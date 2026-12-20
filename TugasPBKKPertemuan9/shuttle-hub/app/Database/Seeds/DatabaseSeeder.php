<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insertBatch([
            [
                'name'          => 'Admin GOR ShuttleHub',
                'email'         => 'admin@shuttlehub.id',
                'phone'         => '081200000001',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Muhammad Daffa Ramadhan',
                'email'         => 'daffa@student.its.ac.id',
                'phone'         => '081234567890',
                'password_hash' => password_hash('daffa123', PASSWORD_DEFAULT),
                'role'          => 'customer',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ]);

        $this->db->table('courts')->insertBatch([
            [
                'name'           => 'Court A1 — BWF Pro Mat',
                'surface_type'   => 'Karpet Vinyl BWF',
                'price_per_hour' => 85000,
                'description'    => 'Lapangan standar turnamen dengan pencahayaan anti-silau 750 lux.',
                'status'         => 'available',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Court A2 — Hardwood Maple',
                'surface_type'   => 'Parket Kayu',
                'price_per_hour' => 75000,
                'description'    => 'Lantai kayu elastis dengan peredam benturan sendi lutut.',
                'status'         => 'available',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Court B1 — Arena Club',
                'surface_type'   => 'Sintetis Sand-Grip',
                'price_per_hour' => 65000,
                'description'    => 'Cocok untuk latihan rutin komunitas dan sparring malam.',
                'status'         => 'available',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'name'           => 'Court VIP — AC Lounge',
                'surface_type'   => 'Karpet Pro + AC',
                'price_per_hour' => 120000,
                'description'    => 'Lapangan privat ber-AC lengkap dengan tribun duduk.',
                'status'         => 'available',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);
    }
}
