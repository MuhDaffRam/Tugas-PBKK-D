# Kalkulator Studio (`CALC // MK-II`)

Aplikasi kalkulator scientific desktop berbasis **WPF (.NET 10 Windows)** dengan desain hardware dark tactile (Obsidian & Signal Amber).

## Perbedaan Utama dengan Referensi (`mashitaaa/kalkulator`)
- **Framework UI**: WPF (`UseWPF`) dengan custom `WindowChrome` dan custom `ControlTemplate` keycap, menggantikan WinForms pastel GDI+.
- **Tema & Palet**: Dark hardware chassis (`#0D0F13`) + layar OLED hitam (`#080A0D`) + aksen Signal Tangerine (`#FF6B1A`), Ice Cyan (`#38BDF8`), dan Phosphor Mint (`#34D399`), menggantikan tema biru muda pastel & ungu membulat.
- **Layout & Geometri**: Portrait studio deck vertikal (`440×720`, resizable) dengan bezel mikro-radius (`4px–6px`), **collapsible scientific matrix (`SCI`)**, dan **slide-over Calculation Tape (`TAPE`)** menggantikan sidebar riwayat permanen di sisi kanan.
- **Engine Ekspresi**: Mendukung evaluasi ekspresi matematika penuh (prioritas operator, tanda kurung, perkalian implisit, live preview, mode `DEG`/`RAD`, memory `MC`/`MR`/`M+`/`M-`, serta shortcut keyboard).

## Struktur Project
- `KalkulatorStudio.csproj` — konfigurasi project WPF `.NET 10`
- `Themes/DarkHardwareTheme.xaml` — token warna dan style tombol taktil
- `MainWindow.xaml` & `MainWindow.xaml.cs` — antarmuka utama, keyboard handler, memory, dan drawer riwayat
- `Engine/CalculatorEngine.cs` — parser & evaluator ekspresi matematika
- `Engine/HistoryEntry.cs` — model entri riwayat perhitungan
- `KalkulatorStudio.Tests/` — unit test untuk `CalculatorEngine`

## Cara Menjalankan
```powershell
dotnet run --project KalkulatorStudio.csproj
```
Untuk menjalankan unit test:
```powershell
dotnet run --project KalkulatorStudio.Tests/KalkulatorStudio.Tests.csproj
```
