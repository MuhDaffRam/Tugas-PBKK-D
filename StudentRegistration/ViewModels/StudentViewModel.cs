using System.Collections.ObjectModel;
using System.ComponentModel;
using System.Runtime.CompilerServices;
using System.Text.RegularExpressions;
using System.Windows;
using System.Windows.Data;
using System.Windows.Input;
using System.Windows.Threading;
using StudentRegistration.Data;
using StudentRegistration.Models;

namespace StudentRegistration.ViewModels;

public class StudentViewModel : INotifyPropertyChanged
{
    public static readonly string[] MajorNames =
    {
        "Teknik Informatika",
        "Sistem Informasi",
        "Teknologi Informasi",
        "Teknik Komputer",
        "Teknik Elektro"
    };

    private static readonly Regex EmailPattern = new(@"^[^@\s]+@[^@\s]+\.[^@\s]+$", RegexOptions.Compiled);

    private readonly StudentRepository _repository = new();
    private readonly ObservableCollection<Student> _students = new();
    private readonly DispatcherTimer _noticeTimer;

    private Student? _selectedStudent;
    private int _editingId;

    private string _nim = "";
    private string _nama = "";
    private string _jurusan = "";
    private string _gender = "";
    private string _email = "";
    private string _searchText = "";

    private string _noticeKind = "";
    private string _noticeTitle = "";
    private string _noticeMessage = "";

    public StudentViewModel()
    {
        StudentsView = CollectionViewSource.GetDefaultView(_students);
        StudentsView.Filter = FilterStudent;

        _noticeTimer = new DispatcherTimer { Interval = TimeSpan.FromSeconds(5) };
        _noticeTimer.Tick += (_, _) => ClearNotice();

        SaveCommand = new RelayCommand(Save);
        DeleteCommand = new RelayCommand(Delete, () => IsEditing);
        ResetCommand = new RelayCommand(Reset);

        try
        {
            _repository.EnsureCreated();
            LoadData();
        }
        catch (Exception ex)
        {
            ShowNotice("error", "Database belum terhubung",
                $"{ex.Message}\nPastikan SQL Server LocalDB sudah terpasang.");
        }
    }

    // ===== Data & daftar =====

    public ICollectionView StudentsView { get; }
    public ObservableCollection<MajorStat> MajorStats { get; } = new();
    public IReadOnlyList<string> Majors => MajorNames;

    public Student? SelectedStudent
    {
        get => _selectedStudent;
        set
        {
            // ListBox mengirim null saat item tersaring pencarian atau daftar dimuat ulang;
            // itu tidak boleh mengosongkan form yang sedang diisi. Pengosongan dilakukan lewat Reset/SetSelected(null).
            if (value == null || ReferenceEquals(_selectedStudent, value)) return;
            SetSelected(value);
        }
    }

    public string SearchText
    {
        get => _searchText;
        set
        {
            if (!SetField(ref _searchText, value ?? "")) return;
            StudentsView.Refresh();
            RaiseCountsChanged();
        }
    }

    // ===== Ringkasan =====

    public int TotalStudents => _students.Count;
    public int TotalMale => _students.Count(s => s.Gender == "Laki-laki");
    public int TotalFemale => _students.Count(s => s.Gender == "Perempuan");
    public int VisibleCount => StudentsView.Cast<object>().Count();
    public string ResultInfo => $"Menampilkan {VisibleCount} dari {TotalStudents} mahasiswa";

    // ===== Form =====

    public string Nim
    {
        get => _nim;
        set => SetField(ref _nim, value ?? "");
    }

    public string Nama
    {
        get => _nama;
        set => SetField(ref _nama, value ?? "");
    }

    public string Jurusan
    {
        get => _jurusan;
        set => SetField(ref _jurusan, value ?? "");
    }

    public string Gender
    {
        get => _gender;
        set => SetField(ref _gender, value ?? "");
    }

    public string Email
    {
        get => _email;
        set => SetField(ref _email, value ?? "");
    }

    public bool IsEditing => _editingId != 0;
    public string FormTitle => IsEditing ? "Ubah Data Mahasiswa" : "Formulir Pendaftaran";
    public string FormHint => IsEditing
        ? "Perbarui data lalu simpan perubahan, atau batalkan."
        : "Lengkapi semua kolom di bawah untuk mendaftarkan mahasiswa baru.";
    public string SaveButtonText => IsEditing ? "Simpan Perubahan" : "Daftarkan Mahasiswa";
    public string ResetButtonText => IsEditing ? "Batal Ubah" : "Kosongkan Form";

    // ===== Notifikasi (banner di dalam form) =====

    public string NoticeKind
    {
        get => _noticeKind;
        private set
        {
            if (SetField(ref _noticeKind, value)) OnPropertyChanged(nameof(HasNotice));
        }
    }

    public string NoticeTitle
    {
        get => _noticeTitle;
        private set => SetField(ref _noticeTitle, value);
    }

    public string NoticeMessage
    {
        get => _noticeMessage;
        private set => SetField(ref _noticeMessage, value);
    }

    public bool HasNotice => _noticeKind.Length > 0;

    // ===== Commands =====

    public ICommand SaveCommand { get; }
    public ICommand DeleteCommand { get; }
    public ICommand ResetCommand { get; }

    // ===== Logika =====

    private bool FilterStudent(object item)
    {
        if (item is not Student student) return false;
        var keyword = SearchText.Trim();
        if (keyword.Length == 0) return true;

        return Contains(student.NIM, keyword)
            || Contains(student.Nama, keyword)
            || Contains(student.Jurusan, keyword)
            || Contains(student.Email, keyword);
    }

    private static bool Contains(string value, string keyword) =>
        value.Contains(keyword, StringComparison.OrdinalIgnoreCase);

    private void LoadData()
    {
        // Ambil dulu dari database; kalau gagal, daftar yang sekarang tidak ikut terhapus.
        var data = _repository.GetAll();

        _students.Clear();
        foreach (var student in data)
        {
            _students.Add(student);
        }
        RefreshSummary();
    }

    private void RefreshSummary()
    {
        MajorStats.Clear();
        var total = _students.Count;
        foreach (var name in MajorNames)
        {
            var count = _students.Count(s => s.Jurusan == name);
            MajorStats.Add(new MajorStat(name, count, total == 0 ? 0 : count * 100.0 / total));
        }
        RaiseCountsChanged();
    }

    private void RaiseCountsChanged()
    {
        OnPropertyChanged(nameof(TotalStudents));
        OnPropertyChanged(nameof(TotalMale));
        OnPropertyChanged(nameof(TotalFemale));
        OnPropertyChanged(nameof(VisibleCount));
        OnPropertyChanged(nameof(ResultInfo));
    }

    // Menerapkan pilihan kartu ke form. null = mode pendaftaran baru (form kosong).
    private void SetSelected(Student? student)
    {
        _selectedStudent = student;
        OnPropertyChanged(nameof(SelectedStudent));

        _editingId = student?.Id ?? 0;
        Nim = student?.NIM ?? "";
        Nama = student?.Nama ?? "";
        Jurusan = student?.Jurusan ?? "";
        Gender = student?.Gender ?? "";
        Email = student?.Email ?? "";

        OnPropertyChanged(nameof(IsEditing));
        OnPropertyChanged(nameof(FormTitle));
        OnPropertyChanged(nameof(FormHint));
        OnPropertyChanged(nameof(SaveButtonText));
        OnPropertyChanged(nameof(ResetButtonText));
    }

    private void Save()
    {
        var student = new Student
        {
            Id = _editingId,
            NIM = Nim.Trim(),
            Nama = Nama.Trim(),
            Jurusan = Jurusan,
            Gender = Gender,
            Email = Email.Trim()
        };

        if (student.NIM.Length == 0 || student.Nama.Length == 0 ||
            student.Jurusan.Length == 0 || student.Gender.Length == 0 || student.Email.Length == 0)
        {
            ShowNotice("warning", "Input tidak lengkap",
                "Semua kolom (NIM, Nama, Jurusan, Gender, Email) wajib diisi.");
            return;
        }

        if (!EmailPattern.IsMatch(student.Email))
        {
            ShowNotice("warning", "Format email tidak valid",
                "Gunakan format seperti nama@domain.com.");
            return;
        }

        try
        {
            if (_repository.ExactDuplicateExists(student))
            {
                ShowNotice("warning", "Data duplikat",
                    "Mahasiswa dengan data yang sama persis sudah terdaftar.");
                return;
            }

            if (_repository.NimExists(student.NIM, student.Id))
            {
                ShowNotice("error", "NIM sudah terdaftar",
                    $"NIM {student.NIM} sudah dipakai mahasiswa lain.");
                return;
            }

            var isNew = student.Id == 0;
            if (isNew)
            {
                _repository.Insert(student);
            }
            else
            {
                _repository.Update(student);
            }

            LoadData();
            SetSelected(null);

            ShowNotice("success",
                isNew ? "Pendaftaran berhasil" : "Perubahan tersimpan",
                isNew
                    ? $"{student.Nama} berhasil didaftarkan."
                    : $"Data {student.Nama} berhasil diperbarui.");
        }
        catch (Exception ex)
        {
            ShowNotice("error", "Terjadi kesalahan", ex.Message);
        }
    }

    private void Delete()
    {
        if (!IsEditing) return;

        var confirm = MessageBox.Show(
            $"Hapus data {Nama} ({Nim})?\nTindakan ini tidak dapat dibatalkan.",
            "Konfirmasi Hapus", MessageBoxButton.YesNo, MessageBoxImage.Question);
        if (confirm != MessageBoxResult.Yes) return;

        var name = Nama;
        try
        {
            _repository.Delete(_editingId);
            LoadData();
            SetSelected(null);
            ShowNotice("success", "Data dihapus", $"{name} sudah dihapus dari daftar.");
        }
        catch (Exception ex)
        {
            ShowNotice("error", "Gagal menghapus", ex.Message);
        }
    }

    private void Reset()
    {
        SetSelected(null);
        ClearNotice();
    }

    private void ShowNotice(string kind, string title, string message)
    {
        NoticeTitle = title;
        NoticeMessage = message;
        NoticeKind = kind;

        // Error tetap tampil sampai pengguna melakukan aksi berikutnya.
        _noticeTimer.Stop();
        if (kind != "error") _noticeTimer.Start();
    }

    private void ClearNotice()
    {
        _noticeTimer.Stop();
        NoticeKind = "";
        NoticeTitle = "";
        NoticeMessage = "";
    }

    // ===== INotifyPropertyChanged =====

    public event PropertyChangedEventHandler? PropertyChanged;

    private void OnPropertyChanged([CallerMemberName] string? propertyName = null) =>
        PropertyChanged?.Invoke(this, new PropertyChangedEventArgs(propertyName));

    private bool SetField<T>(ref T field, T value, [CallerMemberName] string? propertyName = null)
    {
        if (EqualityComparer<T>.Default.Equals(field, value)) return false;
        field = value;
        OnPropertyChanged(propertyName);
        return true;
    }
}
