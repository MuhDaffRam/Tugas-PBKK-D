namespace KalkulatorStudio.Engine;

public enum AngleMode
{
    Degrees,
    Radians
}

public sealed record HistoryEntry(
    int Index,
    string Expression,
    string Result,
    AngleMode Mode,
    DateTime Timestamp)
{
    public string ModeLabel => Mode == AngleMode.Degrees ? "DEG" : "RAD";
    public string TimeLabel => Timestamp.ToString("HH:mm:ss");
}
