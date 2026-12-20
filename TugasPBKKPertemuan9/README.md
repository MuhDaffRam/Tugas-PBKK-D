# PBKK Pertemuan 9 — Framework CodeIgniter 4 (Latihan 1 & 2)

| Identitas | Keterangan |
| --- | --- |
| **Nama** | Muhammad Daffa Ramadhan |
| **NRP** | 5025241216 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Framework** | CodeIgniter 4 (PHP 8.1+ & MySQL) |

---

## Ringkasan Proyek

Repositori ini berisi implementasi tiga aplikasi web berbasis **CodeIgniter 4** dengan pola arsitektur **Model–View–Controller (MVC)**. Setiap aplikasi berdiri secara independen dengan folder, database MySQL, konfigurasi `env`, cookie session (`session.cookieName`), serta port lokal masing-masing agar tidak bentrok ketika dijalankan bersamaan.

| Latihan | Nama Aplikasi | Domain | Folder | URL Lokal | Database MySQL |
| --- | --- | --- | --- | --- | --- |
| **Latihan 1** | **ShuttleHub** | Booking Lapangan Badminton | `shuttle-hub` | `http://localhost:8080` | `shuttlehub_db` |
| **Latihan 2.1** | **SIAKAD** | Sistem Informasi Akademik (3 Role) | `siakad` | `http://localhost:8081` | `siakad_db` |
| **Latihan 2.2** | **HoopKicks** | Toko Sepatu Basket Online | `hoop-kicks` | `http://localhost:8082` | `hoopkicks_db` |

---

## 1. Sekilas CodeIgniter 4 dan Pola MVC

| Lapisan | Lokasi di CI4 | Tanggung Jawab Utama |
| --- | --- | --- |
| **Routes** | `app/Config/Routes.php` | Memetakan URL dan metode HTTP (`GET`/`POST`) ke Controller serta menempelkan Filter akses |
| **Filters** | `app/Filters/` | Middleware autentikasi (`AuthFilter`) dan pembatasan peran (`AdminFilter`, `RoleFilter`) di level server |
| **Controller** | `app/Controllers/` | Menerima request, memvalidasi input, menjalankan aturan bisnis, lalu mengembalikan View atau redirect |
| **Model** | `app/Models/` | Mengelola interaksi tabel MySQL, `$allowedFields`, relasi `JOIN`, dan perhitungan data |
| **View** | `app/Views/` | Merender HTML memakai *View Layouts* (`extend`, `section`, `renderSection`) |

---

## 2. Detail Ketiga Aplikasi

### 2.1 Latihan 1 — ShuttleHub (`shuttle-hub`, Port `8080`)
Aplikasi pemesanan lapangan badminton dengan dua peran (**Admin** dan **Customer**):
- Validasi jam operasional GOR (`07:00–22:00`), pencegahan bentrok jadwal pada lapangan & tanggal yang sama (`BookingModel::isSlotBooked`), serta upload bukti transfer (`JPG`/`PNG`/`WEBP`, maks 2MB).
- Pelanggan dapat melihat riwayat booking (`/my-bookings`) dan membatalkan pesanan berstatus `pending`.
- Admin dapat melihat statistik & estimasi pendapatan (`/admin/dashboard`), mengelola lapangan (`/admin/courts`), dan memverifikasi status booking (`/admin/bookings`).

### 2.2 Latihan 2.1 — SIAKAD (`siakad`, Port `8081`)
Sistem Informasi Akademik Terpadu dengan tiga peran (**Admin**, **Dosen**, **Mahasiswa**) yang dilindungi oleh satu `RoleFilter` dinamis (`role:admin`, `role:dosen`, `role:mahasiswa`):
- **Admin**: Dashboard statistik, tambah mahasiswa (otomatis membuat akun login), dan buka kelas baru (`/admin/master`).
- **Dosen**: Melihat kelas yang diampu, daftar mahasiswa perwalian, dan input nilai angka dengan konversi otomatis ke nilai huruf (`A` s.d. `E`) dan bobot mutu (`4.00` s.d. `0.00`) melalui `FrsDetailModel::konversiNilai()`.
- **Mahasiswa**: Mengisi/drop FRS dengan validasi anti-duplikat, cek kuota kelas, dan batas maksimal SKS semester (`/mahasiswa/frs`), melihat Nilai & IPK kumulatif (`/mahasiswa/nilai`), serta cetak FRS & Transkrip (`/mahasiswa/cetak-frs`, `/mahasiswa/cetak-transkrip`).

### 2.3 Latihan 2.2 — HoopKicks (`hoop-kicks`, Port `8082`)
Toko sepatu basket online bergaya editorial dengan dua peran (**Customer** dan **Admin**):
- Katalog sepatu dengan pencarian (nama/brand/SKU), filter kategori & tipe lapangan (`Indoor` / `Outdoor` / `All-Court`), serta pengurutan harga.
- Halaman detail produk dengan pilihan ukuran (`EU 40–46`), keranjang belanja berbasis session (`/cart`), dan checkout dalam transaksi database (`$db->transStart()` / `transComplete()`) yang otomatis mengurangi stok produk.
- Panel Admin untuk memantau omzet & stok menipis (`<= 5`), CRUD produk, dan update status pesanan (restock otomatis jika status diubah menjadi `cancelled`).

---

## 3. Langkah Instalasi & Menjalankan

1. Pastikan perangkat sudah terpasang **PHP 8.1+** (ekstensi `intl`, `mbstring`, `mysqli`, `fileinfo`), **Composer**, dan **MySQL** (mis. melalui XAMPP / Laragon).
2. Buat 3 database di MySQL: `shuttlehub_db`, `siakad_db`, dan `hoopkicks_db`.
3. Pada masing-masing folder (`shuttle-hub`, `siakad`, `hoop-kicks`), salin `env` menjadi `.env`, pasang dependensi CI4, jalankan migrasi & seeder, lalu jalankan server:

```powershell
# Contoh untuk ShuttleHub (Port 8080)
cd shuttle-hub
copy env .env
composer install
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve --port 8080
```

Ulangi langkah yang sama untuk `siakad` (`--port 8081`) dan `hoop-kicks` (`--port 8082`).

---

## 4. Akun Demo Bawaan Seeder

| Aplikasi | Role | Username / Email | Password |
| --- | --- | --- | --- |
| **ShuttleHub** | Admin | `admin@shuttlehub.id` | `admin123` |
| **ShuttleHub** | Customer | `daffa@student.its.ac.id` | `daffa123` |
| **SIAKAD** | Admin | `admin` | `admin123` |
| **SIAKAD** | Dosen | `dosen01` | `dosen123` |
| **SIAKAD** | Mahasiswa | `5025241216` | `daffa123` |
| **HoopKicks** | Admin | `admin@hoopkicks.id` | `admin123` |
| **HoopKicks** | Customer | `daffa@student.its.ac.id` | `daffa123` |
