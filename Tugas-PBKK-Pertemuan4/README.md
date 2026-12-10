# Student Registry Studio (`ACADEMIA // REGISTRY`)

Aplikasi desktop manajemen registrasi mahasiswa berbasis **WPF (.NET 10 Windows)** yang mengimplementasikan seluruh fitur dari referensi (`Pascalllllll/PBKK-D/Week-04`) dengan desain UI **Midnight Slate & Indigo** 3-zona.

## Fitur Utama
- **CRUD Mahasiswa Lengkap**: Tambah, edit (via tombol Edit atau klik ganda baris), dan hapus data mahasiswa dengan modal konfirmasi di dalam jendela.
- **Validasi Input Ketat**: NRP tepat 10 digit angka dan unik (saat edit, NRP milik data itu sendiri tetap diizinkan), nama wajib diisi, program studi wajib dipilih, dan IPK valid pada rentang `0.00` – `4.00` (mendukung `.` maupun `,`).
- **Pencarian, Filter & Sorting**: Pencarian langsung berdasarkan NRP/nama/prodi, filter per program studi, dan pengurutan kolom di `DataGrid` (termasuk sorting numerik pada IPK).
- **Analytics Rail**: Ringkasan total mahasiswa, rata-rata IPK, IPK tertinggi, rasio Cum Laude (`≥ 3.50`), serta distribusi per program studi.
- **Utilitas Tambahan**: Tombol *Isi Data Contoh*, export data ke **CSV**, badge warna IPK & predikat kelulusan, serta shortcut keyboard (`Enter`, `Esc`, `Del`).

## Cara Menjalankan
```powershell
dotnet run --project "C:\Users\LeleHitam\.gemini\antigravity\scratch\registrasi-mahasiswa\StudentRegistryStudio.csproj"
```
Untuk menjalankan unit test:
```powershell
dotnet run --project "C:\Users\LeleHitam\.gemini\antigravity\scratch\registrasi-mahasiswa\StudentRegistryStudio.Tests\StudentRegistryStudio.Tests.csproj"
```
