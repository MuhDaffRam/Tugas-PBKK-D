using System.Globalization;
using System.Windows.Data;

namespace StudentRegistration.Converters;

// Dipakai untuk RadioButton gender: IsChecked = (Gender == ConverterParameter).
public class StringEqualsConverter : IValueConverter
{
    public object? Convert(object? value, Type targetType, object? parameter, CultureInfo culture) =>
        string.Equals(value as string, parameter as string, StringComparison.Ordinal);

    public object? ConvertBack(object? value, Type targetType, object? parameter, CultureInfo culture) =>
        value is true && parameter != null ? parameter : Binding.DoNothing;
}
