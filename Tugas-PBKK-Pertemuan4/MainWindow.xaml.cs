using System.IO;
using System.Text;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Input;
using System.Windows.Media;
using Microsoft.Win32;
using StudentRegistryStudio.Models;
using StudentRegistryStudio.Services;

namespace StudentRegistryStudio;

public partial class MainWindow : Window
{
    private readonly StudentRegistryService _service = new();
    private Mahasiswa? _editingTarget;
    private Mahasiswa? _pendingDeleteTarget;

    private static readonly Brush AddModeBg = new SolidColorBrush(Color.FromRgb(0x18, 0x1F, 0x3B));
    private static readonly Brush AddModeBorder = new SolidColorBrush(Color.FromRgb(0x33, 0x40, 0x78));
    private static readonly Brush AddModeFg = new SolidColorBrush(Color.FromRgb(0x81, 0x8C, 0xF8));

    private static readonly Brush EditModeBg = new SolidColorBrush(Color.FromRgb(0x2E, 0x20, 0x12));
    private static readonly Brush EditModeBorder = new SolidColorBrush(Color.FromRgb(0x61, 0x42, 0x1F));
    private static readonly Brush EditModeFg = new SolidColorBrush(Color.FromRgb(0xFB, 0xBF, 0x24));

    public MainWindow()
    {
        InitializeComponent();
        RefreshView();
    }

    private void BtnMinimize_Click(object sender, RoutedEventArgs e) =>
        WindowState = WindowState.Minimized;

    private void BtnMaximize_Click(object sender, RoutedEventArgs e) =>
        WindowState = WindowState == WindowState.Maximized ? WindowState.Normal : WindowState.Maximized;

    private void BtnClose_Click(object sender, RoutedEventArgs e) =>
        Close();

    private void BtnFocusNew_Click(object sender, RoutedEventArgs e)
    {
        ResetForm();
        InputNrp.Focus();
    }

    private void BtnSimpan_Click(object sender, RoutedEventArgs e) =>
        SaveForm();

    private void SaveForm()
    {
        string nrp = InputNrp.Text.Trim();
        string nama = InputNama.Text.Trim();
        string prodi = (InputProdi.SelectedItem as ComboBoxItem)?.Content?.ToString() ?? string.Empty;

        string? error = _service.Validate(nrp, nama, prodi, InputIpk.Text, _editingTarget, out double ipk);
        if (error != null)
        {
            TxtError.Text = error;
            ErrorBanner.Visibility = Visibility.Visible;
            return;
        }

        bool isNew = _editingTarget == null;
        Mahasiswa saved = _service.Save(_editingTarget, nrp, nama, prodi, ipk);

        TxtStatus.Text = isNew
            ? $"Mahasiswa baru {saved.Nama} ({saved.NRP}) berhasil ditambahkan."
            : $"Data {saved.Nama} ({saved.NRP}) berhasil diperbarui.";

        ResetForm();
        RefreshView();
    }

    private void BtnBatal_Click(object sender, RoutedEventArgs e)
    {
        ResetForm();
        TxtStatus.Text = "Form dikosongkan.";
    }

    private void ResetForm()
    {
        InputNrp.Text = string.Empty;
        InputNama.Text = string.Empty;
        InputIpk.Text = string.Empty;
        InputProdi.SelectedIndex = -1;
        ErrorBanner.Visibility = Visibility.Collapsed;

        _editingTarget = null;
        TxtFormMode.Text = "MODE: TAMBAH BARU";
        TxtFormMode.Foreground = AddModeFg;
        BadgeFormMode.Background = AddModeBg;
        BadgeFormMode.BorderBrush = AddModeBorder;

        TxtFormTitle.Text = "Tambah Mahasiswa";
        BtnSimpan.Content = "Simpan Data";
        BtnBatal.Content = "Kosongkan";
    }

    private void BtnEdit_Click(object sender, RoutedEventArgs e) =>
        StartEditSelected();

    private void GridMahasiswa_MouseDoubleClick(object sender, MouseButtonEventArgs e) =>
        StartEditSelected();

    private void StartEditSelected()
    {
        if (GridMahasiswa.SelectedItem is not Mahasiswa student)
            return;

        _editingTarget = student;
        InputNrp.Text = student.NRP;
        InputNama.Text = student.Nama;
        InputIpk.Text = student.IPKText;
        InputProdi.SelectedItem = InputProdi.Items
            .OfType<ComboBoxItem>()
            .FirstOrDefault(item => string.Equals(item.Content?.ToString(), student.Prodi, StringComparison.Ordinal));

        ErrorBanner.Visibility = Visibility.Collapsed;

        TxtFormMode.Text = $"MODE: EDIT {student.NRP}";
        TxtFormMode.Foreground = EditModeFg;
        BadgeFormMode.Background = EditModeBg;
        BadgeFormMode.BorderBrush = EditModeBorder;

        TxtFormTitle.Text = $"Edit {student.Nama}";
        BtnSimpan.Content = "Simpan Perubahan";
        BtnBatal.Content = "Batal Edit";
        InputNama.Focus();
        InputNama.CaretIndex = InputNama.Text.Length;
    }

    private void BtnHapus_Click(object sender, RoutedEventArgs e) =>
        RequestDeleteSelected();

    private void RequestDeleteSelected()
    {
        if (GridMahasiswa.SelectedItem is not Mahasiswa student)
            return;

        _pendingDeleteTarget = student;
        TxtConfirmMessage.Text = $"Data \"{student.Nama}\" (NRP {student.NRP}, {student.Prodi}) akan dihapus permanen dari daftar.";
        ConfirmOverlay.Visibility = Visibility.Visible;
    }

    private void BtnConfirmCancel_Click(object sender, RoutedEventArgs e)
    {
        _pendingDeleteTarget = null;
        ConfirmOverlay.Visibility = Visibility.Collapsed;
    }

    private void BtnConfirmDelete_Click(object sender, RoutedEventArgs e)
    {
        if (_pendingDeleteTarget != null)
        {
            Mahasiswa target = _pendingDeleteTarget;
            _service.Remove(target);

            if (ReferenceEquals(_editingTarget, target))
                ResetForm();

            TxtStatus.Text = $"Data {target.Nama} ({target.NRP}) telah dihapus.";
        }

        _pendingDeleteTarget = null;
        ConfirmOverlay.Visibility = Visibility.Collapsed;
        RefreshView();
    }

    private void GridMahasiswa_SelectionChanged(object sender, SelectionChangedEventArgs e)
    {
        bool hasSelection = GridMahasiswa.SelectedItem != null;
        BtnEdit.IsEnabled = hasSelection;
        BtnHapus.IsEnabled = hasSelection;
    }

    private void Filter_Changed(object sender, EventArgs e)
    {
        if (!IsLoaded) return;

        if (BtnClearSearch != null)
            BtnClearSearch.Visibility = string.IsNullOrEmpty(InputCari.Text) ? Visibility.Collapsed : Visibility.Visible;

        RefreshView();
    }

    private void BtnClearSearch_Click(object sender, RoutedEventArgs e)
    {
        InputCari.Text = string.Empty;
        FilterProdi.SelectedIndex = 0;
        RefreshView();
    }

    private void BtnSeedSample_Click(object sender, RoutedEventArgs e)
    {
        if (_service.Students.Count > 0 && IsFilteredEmpty())
        {
            InputCari.Text = string.Empty;
            FilterProdi.SelectedIndex = 0;
            RefreshView();
            return;
        }

        int added = _service.SeedSampleData();
        RefreshView();
        TxtStatus.Text = added > 0
            ? $"{added} data contoh mahasiswa ditambahkan."
            : "Semua data contoh sudah ada di daftar.";
    }

    private void BtnExportCsv_Click(object sender, RoutedEventArgs e)
    {
        string? prodiFilter = (FilterProdi.SelectedItem as ComboBoxItem)?.Content?.ToString();
        IReadOnlyList<Mahasiswa> rows = _service.Query(InputCari.Text, prodiFilter);

        if (rows.Count == 0)
        {
            TxtStatus.Text = "Tidak ada data untuk diekspor ke CSV.";
            return;
        }

        var dialog = new SaveFileDialog
        {
            Title = "Export Daftar Mahasiswa ke CSV",
            Filter = "CSV files (*.csv)|*.csv",
            FileName = $"registrasi-mahasiswa-{DateTime.Now:yyyyMMdd-HHmm}.csv"
        };

        if (dialog.ShowDialog(this) == true)
        {
            File.WriteAllText(dialog.FileName, StudentRegistryService.ExportCsv(rows), Encoding.UTF8);
            TxtStatus.Text = $"Berhasil mengekspor {rows.Count} data ke {Path.GetFileName(dialog.FileName)}.";
        }
    }

    private bool IsFilteredEmpty()
    {
        string? prodiFilter = (FilterProdi.SelectedItem as ComboBoxItem)?.Content?.ToString();
        return _service.Students.Count > 0 && _service.Query(InputCari.Text, prodiFilter).Count == 0;
    }

    private void RefreshView()
    {
        string keyword = InputCari.Text;
        string? prodiFilter = (FilterProdi.SelectedItem as ComboBoxItem)?.Content?.ToString();
        IReadOnlyList<Mahasiswa> filtered = _service.Query(keyword, prodiFilter);

        GridMahasiswa.ItemsSource = null;
        GridMahasiswa.ItemsSource = filtered;

        bool hasFilter = !string.IsNullOrWhiteSpace(keyword)
            || (!string.IsNullOrWhiteSpace(prodiFilter) && prodiFilter != "Semua Prodi");

        TxtJumlahTampil.Text = hasFilter
            ? $"{filtered.Count} dari {_service.Students.Count} data"
            : $"{filtered.Count} data";

        RegistrySummary summary = _service.GetSummary();
        TxtTotal.Text = summary.TotalCount.ToString();
        TxtRataRata.Text = summary.AverageIpk.HasValue ? summary.AverageIpk.Value.ToString("0.00") : "-";
        TxtTertinggi.Text = summary.MaxIpk.HasValue ? summary.MaxIpk.Value.ToString("0.00") : "-";
        TxtCumLaude.Text = $"{summary.CumLaudeCount} mhs";
        ProgCumLaude.Value = summary.TotalCount == 0 ? 0 : (double)summary.CumLaudeCount / summary.TotalCount;

        ListProdiBreakdown.ItemsSource = summary.ProdiBreakdown;

        if (filtered.Count == 0)
        {
            EmptyStatePanel.Visibility = Visibility.Visible;
            if (_service.Students.Count == 0)
            {
                TxtEmptyTitle.Text = "Belum ada data mahasiswa";
                TxtEmptySubtitle.Text = "Gunakan form di sebelah kanan untuk menambah data, atau muat contoh data.";
                BtnEmptyAction.Content = "Isi Data Contoh";
            }
            else
            {
                TxtEmptyTitle.Text = "Tidak ada data yang cocok";
                TxtEmptySubtitle.Text = "Ubah kata kunci pencarian atau reset filter program studi.";
                BtnEmptyAction.Content = "Reset Filter";
            }
        }
        else
        {
            EmptyStatePanel.Visibility = Visibility.Collapsed;
        }
    }

    private void Window_PreviewKeyDown(object sender, KeyEventArgs e)
    {
        if (ConfirmOverlay.Visibility == Visibility.Visible)
        {
            if (e.Key == Key.Escape)
            {
                BtnConfirmCancel_Click(this, new RoutedEventArgs());
                e.Handled = true;
            }
            else if (e.Key == Key.Enter)
            {
                BtnConfirmDelete_Click(this, new RoutedEventArgs());
                e.Handled = true;
            }
            return;
        }

        if (e.Key == Key.Escape && _editingTarget != null)
        {
            ResetForm();
            TxtStatus.Text = "Mode edit dibatalkan.";
            e.Handled = true;
        }
        else if (e.Key == Key.Delete && GridMahasiswa.IsKeyboardFocusWithin && GridMahasiswa.SelectedItem != null)
        {
            RequestDeleteSelected();
            e.Handled = true;
        }
        else if (e.Key == Key.Enter && (InputNrp.IsKeyboardFocusWithin || InputNama.IsKeyboardFocusWithin || InputIpk.IsKeyboardFocusWithin))
        {
            SaveForm();
            e.Handled = true;
        }
    }
}
