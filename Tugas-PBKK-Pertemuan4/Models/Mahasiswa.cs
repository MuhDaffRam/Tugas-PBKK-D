using System.Globalization;

namespace StudentRegistryStudio.Models;

public sealed class Mahasiswa
{
    public string NRP { get; set; }
    public string Nama { get; set; }
    public string Prodi { get; set; }
    public double IPK { get; set; }

    public string IPKText => IPK.ToString("0.00", CultureInfo.InvariantCulture);

    public string Predikat => IPK switch
    {
        >= 3.50 => "Cum Laude",
        >= 3.00 => "Sangat Memuaskan",
        >= 2.50 => "Memuaskan",
        _ => "Cukup"
    };

    public string IpkTone => IPK switch
    {
        >= 3.50 => "High",
        >= 3.00 => "Mid",
        _ => "Low"
    };

    public Mahasiswa(string nrp, string nama, string prodi, double ipk)
    {
        NRP = nrp;
        Nama = nama;
        Prodi = prodi;
        IPK = ipk;
    }
}
