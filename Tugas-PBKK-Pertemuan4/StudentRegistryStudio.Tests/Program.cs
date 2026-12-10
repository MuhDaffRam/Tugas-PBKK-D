using StudentRegistryStudio.Models;
using StudentRegistryStudio.Services;

int passed = 0;
int failed = 0;

void Check(string name, bool condition)
{
    if (condition) passed++;
    else
    {
        failed++;
        Console.WriteLine($"FAIL: {name}");
    }
}

var svc = new StudentRegistryService();

// Validation checks
Check("nrp not 10 digits", svc.Validate("12345", "Budi", "Teknik Informatika", "3.5", null, out _) != null);
Check("nrp non-digits", svc.Validate("502524100A", "Budi", "Teknik Informatika", "3.5", null, out _) != null);
Check("empty nama", svc.Validate("5025241001", "   ", "Teknik Informatika", "3.5", null, out _) != null);
Check("empty prodi", svc.Validate("5025241001", "Budi", "", "3.5", null, out _) != null);
Check("ipk > 4", svc.Validate("5025241001", "Budi", "Teknik Informatika", "4.01", null, out _) != null);
Check("ipk < 0", svc.Validate("5025241001", "Budi", "Teknik Informatika", "-0.1", null, out _) != null);
Check("ipk comma accepted", svc.Validate("5025241001", "Budi", "Teknik Informatika", "3,75", null, out double parsedComma) == null && Math.Abs(parsedComma - 3.75) < 1e-9);

// Add & duplicate NRP check
var m1 = svc.Save(null, "5025241001", "Budi Santoso", "Teknik Informatika", 3.75);
Check("added count 1", svc.Students.Count == 1);
Check("duplicate nrp rejected", svc.Validate("5025241001", "Lain", "Sistem Informasi", "3.20", null, out _) != null);

// Edit self keeps same NRP allowed
Check("edit self same nrp allowed", svc.Validate("5025241001", "Budi Updated", "Teknik Informatika", "3.80", m1, out double updatedIpk) == null);
svc.Save(m1, "5025241001", "Budi Updated", "Teknik Informatika", updatedIpk);
Check("updated nama", m1.Nama == "Budi Updated" && m1.IPKText == "3.80" && m1.Predikat == "Cum Laude");

// Add second student, query & filter
var m2 = svc.Save(null, "5025241002", "Sari Dewi", "Sains Data", 3.10);
Check("query by keyword", svc.Query("sari", null).Count == 1);
Check("query by prodi", svc.Query("", "Teknik Informatika").Count == 1);
Check("query combined", svc.Query("budi", "Sains Data").Count == 0);

// Summary check
var summary = svc.GetSummary();
Check("summary total", summary.TotalCount == 2);
Check("summary avg", Math.Abs((summary.AverageIpk ?? 0) - 3.45) < 1e-9);
Check("summary max", Math.Abs((summary.MaxIpk ?? 0) - 3.80) < 1e-9);
Check("summary cum laude", summary.CumLaudeCount == 1);

// CSV export
string csv = StudentRegistryService.ExportCsv(svc.Students);
Check("csv header and rows", csv.Contains("NRP,Nama,Program Studi,IPK,Predikat") && csv.Contains("5025241001,Budi Updated"));

// Remove
Check("remove student", svc.Remove(m2) && svc.Students.Count == 1);

// Seed sample data (does not duplicate m1's NRP 5025241001)
int seeded = svc.SeedSampleData();
Check("seed skipped existing nrp", seeded == 5 && svc.Students.Count == 6);

Console.WriteLine($"Tests finished: {passed} passed, {failed} failed.");
return failed == 0 ? 0 : 1;
