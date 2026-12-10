# Laporan Tugas 4 PBKK — Aplikasi Desktop Registrasi Mahasiswa (`ACADEMIA // REGISTRY`)

**Nama**: Muhammad Daffa Ramadhan 
**NRP**: 5025241216
**Mata Kuliah**: Pemrograman Berbasis Kerangka Kerja (PBKK)  

---

## 1. Tujuan
Membangun aplikasi desktop manajemen data mahasiswa menggunakan **C#** dan **WPF (.NET 10 Windows)** yang mengimplementasikan alur CRUD, validasi akademik, pencarian/filter, pengurutan tabel, serta ringkasan statistik dengan mengacu pada fungsionalitas referensi `Pascalllllll/PBKK-D/Week-04` dan merancangnya dalam antarmuka studio 3-zona bertema gelap.

---

## 2. Perbandingan Desain UI dengan Referensi
| Aspek | Referensi (`Pascalllllll/PBKK-D/Week-04`) | Implementasi Baru (`StudentRegistryStudio`) |
|---|---|---|
| **Framework UI** | Avalonia UI 11 (Light Theme `#F4F5F7`) | **WPF (.NET 10)** dengan `WindowChrome` kustom |
| **Tema & Palet** | Mode terang putih/abu dengan tombol teal `#0F766E` & merah `#B42318` | **Midnight Slate & Indigo** (`#0B0F19` / `#131B2E`) dengan aksen Indigo (`#6366F1`), Emerald (`#10B981`), Cyan (`#38BDF8`), dan Rose (`#F43F5E`) |
| **Tata Letak** | Header + 3 kartu ringkasan di atas, form di kiri, tabel di kanan | **Workspace 3-Zona**: *Left Analytics Rail* (KPI, progress Cum Laude, distribusi per prodi) → *Center Directory* (pencarian, filter prodi, `DataGrid` ber-badge) → *Right Inspector Form* |
| **Dialog & Umpan Balik** | Window konfirmasi terpisah yang dibuat di code-behind | Modal konfirmasi *in-window* (`ConfirmOverlay`) dengan backdrop gelap, *empty-state* interaktif, banner validasi *inline*, serta *status bar* dengan petunjuk *shortcut* |

---

## 3. Fitur Utama
- **CRUD Data Mahasiswa**: Tambah mahasiswa baru, edit data melalui tombol **Edit Terpilih** atau klik ganda baris tabel, dan hapus data melalui konfirmasi aman terlebih dahulu.
- **Validasi Input Akademik**:
  - NRP wajib tepat **10 digit angka** dan tidak boleh duplikat (kecuali NRP milik mahasiswa yang sedang diedit).
  - Nama lengkap wajib diisi dan program studi wajib dipilih.
  - IPK menerima pemisah titik (`.`) maupun koma (`,`) pada rentang **`0.00` – `4.00`**.
- **Direktori, Pencarian, Filter & Sorting**:
  - Pencarian *real-time* berdasarkan NRP, nama, atau program studi.
  - Dropdown filter per program studi (`Semua Prodi`, `Teknik Informatika`, `Sistem Informasi`, `Teknik Komputer`, `Teknologi Informasi`, `Sains Data`).
  - Pengurutan kolom di `DataGrid` termasuk sorting numerik pada IPK (`SortMemberPath="IPK"`), badge warna IPK (`High` / `Mid` / `Low`), serta kolom otomatis **`Predikat`** (*Cum Laude*, *Sangat Memuaskan*, *Memuaskan*, *Cukup*).
- **Left Analytics Rail & Utilitas**:
  - Menampilkan **Total Mahasiswa**, **Rata-Rata IPK**, **IPK Tertinggi**, rasio **Cum Laude (≥ 3.50)** dengan `ProgressBar`, dan **Distribusi Prodi** secara langsung.
  - Tombol **Isi Data Contoh** untuk simulasi cepat dan **Export ke CSV** untuk menyimpan data tabel ke berkas `.csv`.
- **Shortcut Keyboard**: `Enter` untuk menyimpan form/konfirmasi hapus, `Esc` untuk membatalkan mode edit/menutup modal, dan `Del` untuk menghapus baris terpilih pada tabel.

---

## 4. Struktur Project
```text
Tugas-PBKK-Pertemuan4/
├── StudentRegistryStudio.csproj
├── App.xaml & App.xaml.cs
├── MainWindow.xaml & MainWindow.xaml.cs
├── Themes/
│   └── StudioTheme.xaml
├── Models/
│   └── Mahasiswa.cs
├── Services/
│   └── StudentRegistryService.cs
└── StudentRegistryStudio.Tests/
    ├── StudentRegistryStudio.Tests.csproj
    └── Program.cs
```

---

## 5. Penjelasan Komponen Utama
- **`Models/Mahasiswa.cs`**: Merepresentasikan entitas mahasiswa (`NRP`, `Nama`, `Prodi`, `IPK`) beserta properti komputasi `IPKText` (`0.00`), `Predikat`, dan `IpkTone`.
- **`Services/StudentRegistryService.cs`**: Mengenkapsulasi logika bisnis (`Validate`, `Save`, `Remove`, `Query`, `GetSummary`, `SeedSampleData`, dan `ExportCsv`) serta record `RegistrySummary` dan `ProdiBreakdownItem` agar terpisah dari layer UI.
- **`Themes/StudioTheme.xaml`**: Mendefinisikan tema gelap *Midnight Slate* termasuk styling kustom untuk `TextBox`, `ComboBox`, `DataGrid`, dan tombol aksi.
- **`MainWindow.xaml` & `MainWindow.xaml.cs`**: Menghubungkan ketiga zona workspace dengan `StudentRegistryService`, mengelola state tambah/edit, modal konfirmasi hapus, dan export file CSV via `SaveFileDialog`.

---

## 6. Cara Menjalankan & Pengujian
Menjalankan aplikasi desktop:
```powershell
dotnet run --project StudentRegistryStudio.csproj
```

Menjalankan unit test service & validasi:
```powershell
dotnet run --project StudentRegistryStudio.Tests/StudentRegistryStudio.Tests.csproj
```

**Ringkasan Hasil Verifikasi:**
- `dotnet build StudentRegistryStudio.csproj` berhasil dengan `0 Warning(s)` dan `0 Error(s)`.
- `StudentRegistryStudio.Tests` lulus seluruhnya: **`21 passed, 0 failed`**.
- Jendela aplikasi terverifikasi tampil aktif saat dijalankan (`Visible=True`, judul `ACADEMIA // Registrasi Mahasiswa`, ukuran `1240×760`).
