# Laporan Tugas 3 — Kalkulator Scientific (`CALC // MK-II`)

**Nama**: Muhammad Daffa Ramadhan
**NRP**: 5025241216 
**Mata Kuliah**: Pemrograman Berbasis Kerangka Kerja (PBKK)  

---

## 1. Tujuan
Membangun aplikasi desktop kalkulator scientific menggunakan **C#** dan **WPF (.NET 10 Windows)** dengan pemisahan logika perhitungan dari antarmuka (`CalculatorEngine`), sekaligus merancang identitas visual dan tata letak UI yang berbeda total dari proyek referensi (`mashitaaa/kalkulator`).

---

## 2. Perbandingan Desain UI dengan Referensi
| Aspek | Referensi (`mashitaaa/kalkulator`) | Implementasi Baru (`KalkulatorStudio`) |
|---|---|---|
| **Framework UI** | Windows Forms + GDI+ (`RoundedPanel` / `RoundedButton`) | **WPF (.NET 10)** dengan `WindowChrome` kustom & `ControlTemplate` keycap taktil |
| **Palet & Tema** | Tema terang pastel (biru muda `#C6E2F0`, ungu lavender, coral) | **Dark Hardware Studio** — chassis obsidian (`#0D0F13`), layar OLED gelap (`#080A0D`), tombol `=` Signal Tangerine (`#FF6B1A`), operator Ice Cyan (`#38BDF8`), & live preview Phosphor Mint (`#34D399`) |
| **Geometri** | Sudut membulat besar (`Radius 12–16`), tampilan datar | Sudut tajam mikro (`4px–6px`), bevel atas halus, dan efek kedalaman tekan fisik pada keycap |
| **Tata Letak** | Landscape tetap (`700×520`), bar `C (Clear)` lebar di tengah, sidebar riwayat permanen di kanan | **Portrait vertikal resizable (`440×720`)**, matriks scientific *collapsible* (`SCI`), strip memori & kurung (`MC`, `MR`, `M+`, `M-`, `(`, `)`), dan drawer **Calculation Tape (`TAPE`)** model *slide-over overlay* |
| **Layar & Error** | 1 baris angka + popup `MessageBox` saat terjadi error | Layar 2 baris (ekspresi + hasil), indikator `DEG`/`RAD` & `M`, tombol `COPY`, *live preview* hasil, dan pesan error *inline* langsung di layar |

---

## 3. Fitur Utama
- **Operasi Dasar & Prioritas Ekspresi**: Penjumlahan (`+`), pengurangan (`−`), perkalian (`×`), pembagian (`÷`), pangkat (`^`), persen (`%`), negasi (`±`), tanda kurung `( )`, dan perkalian implisit (mis. `2π`, `2(3+4)`).
- **Fungsi Scientific & Mode Sudut**: `sin`, `cos`, `tan`, `log`, `ln`, `√x`, `x²`, `xʸ`, `1/x`, konstanta `π`, serta toggle mode sudut **`DEG` / `RAD`**.
- **Memori & Utilitas**: Penyimpanan memori (`MC`, `MR`, `M+`, `M-`), tombol salin hasil (`COPY`), *auto-close* tanda kurung saat evaluasi, serta *live preview* hasil sebelum menekan `=`.
- **Calculation Tape (`TAPE`)**: Menyimpan riwayat perhitungan lengkap dengan mode sudut dan timestamp; klik salah satu item untuk memakai ulang hasilnya, atau bersihkan seluruh riwayat.
- **Dukungan Keyboard Penuh**: Angka `0–9`, operator `+ - * / ^ % ( )`, `Enter` (`=`), `Backspace` (`DEL`), `Esc` (`AC` / tutup drawer), `Ctrl+C` (salin), dan `Ctrl+H` (buka/tutup `TAPE`).

---

## 4. Struktur Project
```text
kalkulator-studio/
├── KalkulatorStudio.csproj
├── App.xaml & App.xaml.cs
├── MainWindow.xaml & MainWindow.xaml.cs
├── Themes/
│   └── DarkHardwareTheme.xaml
├── Engine/
│   ├── CalculatorEngine.cs
│   └── HistoryEntry.cs
└── KalkulatorStudio.Tests/
    ├── KalkulatorStudio.Tests.csproj
    └── Program.cs
```

---

## 5. Penjelasan Komponen Utama
- **`Engine/CalculatorEngine.cs`**: Parser dan evaluator ekspresi matematika berbasis *recursive descent* (`Evaluate`, `TryEvaluatePreview`, `FormatResult`) yang menangani prioritas operator, asosiatif kanan pada pangkat (`2^3^2`), pembagian nol (`DivideByZeroException`), domain akar/logaritma negatif (`ArgumentException`), dan sudut asimtot `tan(90°)` (`ArithmeticException`).
- **`Engine/HistoryEntry.cs`**: Record `HistoryEntry` dan enum `AngleMode` (`Degrees`, `Radians`) untuk mencatat setiap riwayat ekspresi beserta waktu dan mode sudutnya.
- **`Themes/DarkHardwareTheme.xaml`**: Resource dictionary berisi token warna dark hardware dan `ControlTemplate` kustom (`NumKeyStyle`, `OpKeyStyle`, `SciKeyStyle`, `DangerKeyStyle`, `EqualsKeyStyle`, `MicroKeyStyle`, `HeaderToggleStyle`).
- **`MainWindow.xaml` & `MainWindow.xaml.cs`**: Mengatur layout deck kalkulator, *WindowChrome* kustom, *Calculation Tape* overlay, manajemen memori, dan *keyboard shortcut*.

---

## 6. Cara Menjalankan & Pengujian
Menjalankan aplikasi desktop:
```powershell
dotnet run --project KalkulatorStudio.csproj
```

Menjalankan unit test engine:
```powershell
dotnet run --project KalkulatorStudio.Tests/KalkulatorStudio.Tests.csproj
```

**Ringkasan Hasil Verifikasi:**
- `dotnet build KalkulatorStudio.csproj` berhasil dengan `0 Warning(s)` dan `0 Error(s)`.
- `KalkulatorStudio.Tests` lulus seluruhnya: **`30 passed, 0 failed`**.
- Jendela aplikasi terverifikasi tampil aktif saat dijalankan (`Visible=True`, judul `CALC // MK-II`, ukuran `440×720`).
