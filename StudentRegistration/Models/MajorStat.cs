namespace StudentRegistration.Models;

// Satu baris statistik jurusan: nama, jumlah mahasiswa, dan persentasenya dari total.
public record MajorStat(string Name, int Count, double Percent);
