# Student Registration (C# WPF, MVVM)

Aplikasi desktop registrasi dan pengelolaan data mahasiswa berbasis **C#**, **.NET 10**, dan **WPF** dengan pola **MVVM**. Data disimpan di **SQL Server LocalDB**. Database dan tabel dibuat otomatis saat aplikasi pertama kali dijalankan.

## Fitur

- **CRUD mahasiswa**: NIM, nama, jurusan, jenis kelamin, email.
- **Validasi**: input tidak lengkap, format email, NIM duplikat, dan data identik.
- **Pencarian langsung** saat mengetik (nama, NIM, jurusan, email).
- **Ringkasan**: total mahasiswa, jumlah per gender, dan bar persentase per jurusan.
- **Daftar kartu**: klik kartu untuk mengubah atau menghapus data.
- **Notifikasi di dalam form** (sukses, peringatan, error), tanpa pop-up berulang.

## Struktur

```plaintext
StudentRegistration/
├── Converters/StringEqualsConverter.cs   # Binding RadioButton gender
├── Data/StudentRepository.cs             # Akses SQL LocalDB + pembuatan DB/tabel otomatis
├── Models/Student.cs, MajorStat.cs
├── Themes/Styles.xaml                    # Palet warna dan style kontrol
├── ViewModels/RelayCommand.cs, StudentViewModel.cs
├── App.xaml(.cs), MainWindow.xaml(.cs)
└── StudentRegistration.csproj
```

## Menjalankan

Prasyarat: Windows, .NET SDK 10, dan SQL Server LocalDB (sudah termasuk di Visual Studio workload *.NET desktop development*).

```bash
cd StudentRegistration
dotnet run
```

Bila memakai .NET 8, ubah `TargetFramework` di `.csproj` menjadi `net8.0-windows`.

## Skenario pengujian

| Kasus | Langkah | Hasil yang diharapkan |
|---|---|---|
| Tambah valid | Isi semua kolom, klik *Daftarkan Mahasiswa* | Banner hijau "Pendaftaran berhasil", kartu baru muncul |
| Tidak lengkap | Kosongkan satu kolom, klik simpan | Banner kuning "Input tidak lengkap" |
| Email salah | Isi email tanpa `@` | Banner kuning "Format email tidak valid" |
| NIM duplikat | Pakai NIM yang sudah ada | Banner merah "NIM sudah terdaftar" |
| Data identik | Isi data sama persis dengan data lain | Banner kuning "Data duplikat" |
| Ubah | Klik kartu, edit, klik *Simpan Perubahan* | Banner hijau "Perubahan tersimpan" |
| Hapus | Klik kartu, klik *Hapus*, pilih Ya | Banner hijau "Data dihapus" |
| Cari | Ketik di kolom pencarian | Daftar tersaring seketika |
