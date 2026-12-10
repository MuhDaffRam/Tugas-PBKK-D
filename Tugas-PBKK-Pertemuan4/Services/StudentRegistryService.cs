using System.Globalization;
using System.Text;
using StudentRegistryStudio.Models;

namespace StudentRegistryStudio.Services;

public sealed record ProdiBreakdownItem(string Prodi, int Count, double Ratio);

public sealed record RegistrySummary(
    int TotalCount,
    double? AverageIpk,
    double? MaxIpk,
    int CumLaudeCount,
    IReadOnlyList<ProdiBreakdownItem> ProdiBreakdown);

public sealed class StudentRegistryService
{
    public static readonly IReadOnlyList<string> ProdiOptions =
    [
        "Teknik Informatika",
        "Sistem Informasi",
        "Teknik Komputer",
        "Teknologi Informasi",
        "Sains Data"
    ];

    private readonly List<Mahasiswa> _students = new();

    public IReadOnlyList<Mahasiswa> Students => _students;

    public string? Validate(
        string nrp,
        string nama,
        string prodi,
        string? ipkInput,
        Mahasiswa? editingTarget,
        out double ipk)
    {
        ipk = 0;
        string cleanNrp = (nrp ?? string.Empty).Trim();
        string cleanNama = (nama ?? string.Empty).Trim();
        string cleanProdi = (prodi ?? string.Empty).Trim();

        if (cleanNrp.Length != 10 || !cleanNrp.All(char.IsDigit))
            return "NRP harus 10 digit angka.";

        if (_students.Any(m => !ReferenceEquals(m, editingTarget) && m.NRP == cleanNrp))
            return $"NRP {cleanNrp} sudah terdaftar.";

        if (cleanNama.Length == 0)
            return "Nama lengkap wajib diisi.";

        if (cleanProdi.Length == 0)
            return "Program studi belum dipilih.";

        string ipkNormalized = (ipkInput ?? string.Empty).Trim().Replace(',', '.');
        if (!double.TryParse(ipkNormalized, NumberStyles.Float, CultureInfo.InvariantCulture, out ipk))
            return "IPK harus berupa angka valid, misalnya 3.50.";

        if (double.IsNaN(ipk) || double.IsInfinity(ipk) || ipk < 0 || ipk > 4)
            return "IPK harus berada di antara 0.00 sampai 4.00.";

        return null;
    }

    public Mahasiswa Save(Mahasiswa? editingTarget, string nrp, string nama, string prodi, double ipk)
    {
        string cleanNrp = nrp.Trim();
        string cleanNama = nama.Trim();
        string cleanProdi = prodi.Trim();
        double roundedIpk = Math.Round(ipk, 2, MidpointRounding.AwayFromZero);

        if (editingTarget == null)
        {
            var created = new Mahasiswa(cleanNrp, cleanNama, cleanProdi, roundedIpk);
            _students.Add(created);
            return created;
        }

        editingTarget.NRP = cleanNrp;
        editingTarget.Nama = cleanNama;
        editingTarget.Prodi = cleanProdi;
        editingTarget.IPK = roundedIpk;
        return editingTarget;
    }

    public bool Remove(Mahasiswa student) => _students.Remove(student);

    public IReadOnlyList<Mahasiswa> Query(string? keyword, string? prodiFilter)
    {
        string q = (keyword ?? string.Empty).Trim();
        bool filterProdi = !string.IsNullOrWhiteSpace(prodiFilter)
            && !string.Equals(prodiFilter, "Semua Prodi", StringComparison.OrdinalIgnoreCase);

        return _students
            .Where(m =>
                (!filterProdi || string.Equals(m.Prodi, prodiFilter, StringComparison.OrdinalIgnoreCase))
                && (q.Length == 0
                    || m.NRP.Contains(q, StringComparison.OrdinalIgnoreCase)
                    || m.Nama.Contains(q, StringComparison.OrdinalIgnoreCase)
                    || m.Prodi.Contains(q, StringComparison.OrdinalIgnoreCase)))
            .ToList();
    }

    public RegistrySummary GetSummary()
    {
        int total = _students.Count;
        double? avg = total == 0 ? null : _students.Average(m => m.IPK);
        double? max = total == 0 ? null : _students.Max(m => m.IPK);
        int cumLaude = _students.Count(m => m.IPK >= 3.50);

        var breakdown = ProdiOptions
            .Select(prodi =>
            {
                int count = _students.Count(m => m.Prodi == prodi);
                double ratio = total == 0 ? 0 : (double)count / total;
                return new ProdiBreakdownItem(prodi, count, ratio);
            })
            .ToList();

        return new RegistrySummary(total, avg, max, cumLaude, breakdown);
    }

    public int SeedSampleData()
    {
        (string Nrp, string Nama, string Prodi, double Ipk)[] samples =
        [
            ("5025241001", "Nadia Kusuma Wardani", "Teknik Informatika", 3.86),
            ("5025241014", "Raka Pratama Putra", "Sistem Informasi", 3.42),
            ("5025241028", "Aulia Rahmawati", "Sains Data", 3.91),
            ("5025241039", "Dimas Aditya Nugroho", "Teknik Komputer", 2.88),
            ("5025241052", "Farhan Mahendra", "Teknologi Informasi", 3.55),
            ("5025241067", "Siti Nurhaliza", "Teknik Informatika", 3.18)
        ];

        int added = 0;
        foreach (var s in samples)
        {
            if (_students.All(m => m.NRP != s.Nrp))
            {
                _students.Add(new Mahasiswa(s.Nrp, s.Nama, s.Prodi, s.Ipk));
                added++;
            }
        }
        return added;
    }

    public static string ExportCsv(IEnumerable<Mahasiswa> rows)
    {
        var sb = new StringBuilder();
        sb.AppendLine("NRP,Nama,Program Studi,IPK,Predikat");
        foreach (var m in rows)
        {
            sb.AppendLine($"{EscapeCsv(m.NRP)},{EscapeCsv(m.Nama)},{EscapeCsv(m.Prodi)},{m.IPKText},{EscapeCsv(m.Predikat)}");
        }
        return sb.ToString();
    }

    private static string EscapeCsv(string value)
    {
        if (value.Contains(',') || value.Contains('"') || value.Contains('\n'))
            return $"\"{value.Replace("\"", "\"\"")}\"";
        return value;
    }
}
