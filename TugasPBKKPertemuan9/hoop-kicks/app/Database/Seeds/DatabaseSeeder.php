<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->insertBatch([
            ['name' => 'Admin HoopKicks', 'email' => 'admin@hoopkicks.id', 'password_hash' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin'],
            ['name' => 'Muhammad Daffa Ramadhan', 'email' => 'daffa@student.its.ac.id', 'password_hash' => password_hash('daffa123', PASSWORD_DEFAULT), 'role' => 'customer'],
        ]);

        $this->db->table('categories')->insertBatch([
            ['name' => 'Guard Speed', 'slug' => 'guard-speed'],
            ['name' => 'All-Around', 'slug' => 'all-around'],
            ['name' => 'Power Cushion', 'slug' => 'power-cushion'],
        ]);

        $this->db->table('products')->insertBatch([
            ['category_id' => 1, 'sku' => 'HK-SAB-01', 'brand' => 'Nike', 'name' => 'Sabrina 2 EP Court Edition', 'court_type' => 'All-Court', 'price' => 2099000, 'stock' => 12, 'description' => 'Responsif dengan Air Zoom di forefoot untuk guard lincah.', 'is_featured' => 1],
            ['category_id' => 2, 'sku' => 'HK-AE1-02', 'brand' => 'Adidas', 'name' => 'AE 1 Low Best of Adi', 'court_type' => 'Indoor', 'price' => 1950000, 'stock' => 8, 'description' => 'Traksi herringbone tajam dengan Lightboost midsole.', 'is_featured' => 1],
            ['category_id' => 3, 'sku' => 'HK-LBJ-03', 'brand' => 'Nike', 'name' => 'LeBron NXXT Gen AMPD', 'court_type' => 'All-Court', 'price' => 2499000, 'stock' => 4, 'description' => 'Bantalan maksimal untuk forward dan center eksplosif.', 'is_featured' => 0],
            ['category_id' => 1, 'sku' => 'HK-WOW-04', 'brand' => 'Li-Ning', 'name' => 'Way of Wade 11', 'court_type' => 'Outdoor', 'price' => 2799000, 'stock' => 10, 'description' => 'Carbon core support dengan outsole tahan aspal outdoor.', 'is_featured' => 1],
        ]);
    }
}
