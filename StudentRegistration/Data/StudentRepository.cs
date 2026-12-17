using Microsoft.Data.SqlClient;
using StudentRegistration.Models;

namespace StudentRegistration.Data;

public class StudentRepository
{
    private const string Server = @"(localdb)\MSSQLLocalDB";
    private const string DatabaseName = "StudentRegistrationDB";

    private static string BuildConnectionString(string database) =>
        $"Server={Server};Database={database};Trusted_Connection=True;TrustServerCertificate=True;";

    private static SqlConnection OpenConnection()
    {
        var connection = new SqlConnection(BuildConnectionString(DatabaseName));
        connection.Open();
        return connection;
    }

    // Membuat database dan tabel secara otomatis saat pertama kali dijalankan,
    // sehingga tidak perlu menjalankan skrip SQL manual.
    public void EnsureCreated()
    {
        using (var master = new SqlConnection(BuildConnectionString("master")))
        {
            master.Open();
            using var createDb = new SqlCommand(
                $"IF DB_ID(N'{DatabaseName}') IS NULL CREATE DATABASE [{DatabaseName}];", master);
            createDb.ExecuteNonQuery();
        }

        using var connection = OpenConnection();
        const string createTable = @"
            IF OBJECT_ID(N'dbo.Students', N'U') IS NULL
            CREATE TABLE dbo.Students (
                Id      INT IDENTITY(1,1) PRIMARY KEY,
                NIM     NVARCHAR(20)  NOT NULL UNIQUE,
                Nama    NVARCHAR(100) NOT NULL,
                Jurusan NVARCHAR(50)  NOT NULL,
                Gender  NVARCHAR(20)  NOT NULL,
                Email   NVARCHAR(100) NOT NULL
            );";
        using var command = new SqlCommand(createTable, connection);
        command.ExecuteNonQuery();
    }

    public List<Student> GetAll()
    {
        var students = new List<Student>();
        using var connection = OpenConnection();
        using var command = new SqlCommand(
            "SELECT Id, NIM, Nama, Jurusan, Gender, Email FROM dbo.Students ORDER BY Id DESC", connection);
        using var reader = command.ExecuteReader();
        while (reader.Read())
        {
            students.Add(new Student
            {
                Id = reader.GetInt32(0),
                NIM = reader.GetString(1),
                Nama = reader.GetString(2),
                Jurusan = reader.GetString(3),
                Gender = reader.GetString(4),
                Email = reader.GetString(5)
            });
        }
        return students;
    }

    public void Insert(Student student)
    {
        using var connection = OpenConnection();
        using var command = new SqlCommand(
            "INSERT INTO dbo.Students (NIM, Nama, Jurusan, Gender, Email) VALUES (@NIM, @Nama, @Jurusan, @Gender, @Email)",
            connection);
        AddStudentParameters(command, student);
        command.ExecuteNonQuery();
    }

    public void Update(Student student)
    {
        using var connection = OpenConnection();
        using var command = new SqlCommand(
            "UPDATE dbo.Students SET NIM=@NIM, Nama=@Nama, Jurusan=@Jurusan, Gender=@Gender, Email=@Email WHERE Id=@Id",
            connection);
        command.Parameters.AddWithValue("@Id", student.Id);
        AddStudentParameters(command, student);
        command.ExecuteNonQuery();
    }

    public void Delete(int id)
    {
        using var connection = OpenConnection();
        using var command = new SqlCommand("DELETE FROM dbo.Students WHERE Id=@Id", connection);
        command.Parameters.AddWithValue("@Id", id);
        command.ExecuteNonQuery();
    }

    // True bila NIM sudah dipakai mahasiswa lain (excludeId = data yang sedang diubah).
    public bool NimExists(string nim, int excludeId)
    {
        using var connection = OpenConnection();
        using var command = new SqlCommand(
            "SELECT COUNT(1) FROM dbo.Students WHERE NIM = @NIM AND Id <> @ExcludeId", connection);
        command.Parameters.AddWithValue("@NIM", nim);
        command.Parameters.AddWithValue("@ExcludeId", excludeId);
        return Convert.ToInt32(command.ExecuteScalar()) > 0;
    }

    // True bila ada data lain dengan seluruh kolom yang sama persis.
    public bool ExactDuplicateExists(Student student)
    {
        using var connection = OpenConnection();
        using var command = new SqlCommand(@"
            SELECT COUNT(1) FROM dbo.Students
            WHERE NIM = @NIM AND Nama = @Nama AND Jurusan = @Jurusan
              AND Gender = @Gender AND Email = @Email AND Id <> @ExcludeId", connection);
        AddStudentParameters(command, student);
        command.Parameters.AddWithValue("@ExcludeId", student.Id);
        return Convert.ToInt32(command.ExecuteScalar()) > 0;
    }

    private static void AddStudentParameters(SqlCommand command, Student student)
    {
        command.Parameters.AddWithValue("@NIM", student.NIM);
        command.Parameters.AddWithValue("@Nama", student.Nama);
        command.Parameters.AddWithValue("@Jurusan", student.Jurusan);
        command.Parameters.AddWithValue("@Gender", student.Gender);
        command.Parameters.AddWithValue("@Email", student.Email);
    }
}
