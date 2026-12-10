using System.Collections.ObjectModel;
using System.Globalization;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Threading;
using KalkulatorStudio.Engine;

namespace KalkulatorStudio;

public partial class MainWindow : Window
{
    private readonly CalculatorEngine _engine = new();
    private readonly ObservableCollection<HistoryEntry> _history = new();
    private readonly DispatcherTimer _copyResetTimer = new() { Interval = TimeSpan.FromSeconds(1.5) };

    private AngleMode _angleMode = AngleMode.Degrees;
    private string _expression = string.Empty;
    private string _lastResult = "0";
    private bool _hasEvaluated;
    private bool _isErrorState;
    private double _memoryValue;
    private int _historyCounter;

    private static readonly Brush PrimaryTextBrush = new SolidColorBrush(Color.FromRgb(0xF8, 0xFA, 0xFC));
    private static readonly Brush LivePreviewBrush = new SolidColorBrush(Color.FromRgb(0x34, 0xD3, 0x99));
    private static readonly Brush ErrorTextBrush = new SolidColorBrush(Color.FromRgb(0xFB, 0x71, 0x85));

    public MainWindow()
    {
        InitializeComponent();
        LstHistory.ItemsSource = _history;
        _copyResetTimer.Tick += (_, _) =>
        {
            BtnCopy.Content = "COPY";
            _copyResetTimer.Stop();
        };
        RefreshScreen();
    }

    private void BtnMinimize_Click(object sender, RoutedEventArgs e) =>
        WindowState = WindowState.Minimized;

    private void BtnClose_Click(object sender, RoutedEventArgs e) =>
        Close();

    private void BtnAngleMode_Click(object sender, RoutedEventArgs e)
    {
        _angleMode = _angleMode == AngleMode.Degrees ? AngleMode.Radians : AngleMode.Degrees;
        string label = _angleMode == AngleMode.Degrees ? "DEG" : "RAD";
        BtnAngleMode.Content = label;
        TxtAngleStatus.Text = label;

        if (_hasEvaluated && !_isErrorState && !string.IsNullOrEmpty(_expression))
        {
            EvaluateCurrent(recordHistory: false);
        }
        else
        {
            RefreshScreen();
        }
    }

    private void ToggleSci_Changed(object sender, RoutedEventArgs e)
    {
        if (SciDeck == null) return;
        SciDeck.Visibility = ToggleSci.IsChecked == true ? Visibility.Visible : Visibility.Collapsed;
    }

    private void ToggleTape_Changed(object sender, RoutedEventArgs e)
    {
        if (TapeDrawer == null) return;
        TapeDrawer.Visibility = ToggleTape.IsChecked == true ? Visibility.Visible : Visibility.Collapsed;
        UpdateEmptyTapeVisibility();
    }

    private void BtnCloseTape_Click(object sender, RoutedEventArgs e) =>
        ToggleTape.IsChecked = false;

    private void BtnDigit_Click(object sender, RoutedEventArgs e)
    {
        if (sender is Button { Tag: string digit })
            AppendDigit(digit);
    }

    private void AppendDigit(string digit)
    {
        ResetIfErrorOrEvaluated(clearResult: true);

        if (_expression == "0")
            _expression = digit;
        else
            _expression += digit;

        RefreshScreen();
    }

    private void BtnDecimal_Click(object sender, RoutedEventArgs e) =>
        AppendDecimal();

    private void AppendDecimal()
    {
        ResetIfErrorOrEvaluated(clearResult: true);

        if (string.IsNullOrEmpty(_expression) || EndsWithOperatorOrOpenParen())
        {
            _expression += "0.";
            RefreshScreen();
            return;
        }

        string currentNumber = GetTrailingNumberSegment();
        if (currentNumber.Contains('.'))
            return;

        if (EndsWithValueToken() && currentNumber.Length == 0)
            _expression += " × 0.";
        else
            _expression += ".";

        RefreshScreen();
    }

    private void BtnOperator_Click(object sender, RoutedEventArgs e)
    {
        if (sender is Button { Tag: string op })
            AppendOperator(op);
    }

    private void AppendOperator(string op)
    {
        if (_isErrorState)
        {
            _expression = "0";
            _isErrorState = false;
        }

        if (_hasEvaluated)
        {
            _expression = _lastResult;
            _hasEvaluated = false;
        }

        if (string.IsNullOrEmpty(_expression))
        {
            if (op is "−" or "-")
            {
                _expression = "−";
                RefreshScreen();
                return;
            }
            _expression = "0";
        }

        // Replace trailing operator if user taps a new binary operator consecutively
        if (EndsWithBinaryOperator(out int opSpanLength))
        {
            _expression = _expression[..^opSpanLength] + FormatOperatorToken(op);
        }
        else if (_expression.EndsWith('('))
        {
            if (op is "−" or "-")
                _expression += "−";
        }
        else
        {
            _expression += FormatOperatorToken(op);
        }

        RefreshScreen();
    }

    private static string FormatOperatorToken(string op) => op == "^" ? "^" : $" {op} ";

    private void BtnParen_Click(object sender, RoutedEventArgs e)
    {
        if (sender is Button { Tag: string paren })
            AppendParen(paren);
    }

    private void AppendParen(string paren)
    {
        if (paren == "(")
        {
            ResetIfErrorOrEvaluated(clearResult: true);
            _expression += "(";
        }
        else
        {
            if (_isErrorState) return;
            int openCount = _expression.Count(c => c == '(');
            int closeCount = _expression.Count(c => c == ')');
            if (openCount > closeCount && !EndsWithOperatorOrOpenParen())
                _expression += ")";
        }

        RefreshScreen();
    }

    private void BtnSciFunc_Click(object sender, RoutedEventArgs e)
    {
        if (sender is Button { Tag: string func })
            AppendFunction(func);
    }

    private void AppendFunction(string func)
    {
        ResetIfErrorOrEvaluated(clearResult: true);
        string prefix = func == "sqrt" ? "√(" : $"{func}(";
        _expression += prefix;
        RefreshScreen();
    }

    private void BtnConstant_Click(object sender, RoutedEventArgs e)
    {
        if (sender is Button { Tag: string constant })
        {
            ResetIfErrorOrEvaluated(clearResult: true);
            _expression += constant;
            RefreshScreen();
        }
    }

    private void BtnSquare_Click(object sender, RoutedEventArgs e)
    {
        if (_isErrorState) return;

        if (_hasEvaluated)
        {
            _expression = FormatParenthesizedIfNeeded(_lastResult) + "^2";
            _hasEvaluated = false;
            RefreshScreen();
            return;
        }

        if (string.IsNullOrEmpty(_expression) || EndsWithOperatorOrOpenParen())
            return;

        _expression += "^2";
        RefreshScreen();
    }

    private void BtnInverse_Click(object sender, RoutedEventArgs e)
    {
        if (_isErrorState) return;

        if (_hasEvaluated)
        {
            _expression = $"inv({_lastResult})";
            _hasEvaluated = false;
            EvaluateCurrent(recordHistory: true);
            return;
        }

        if (string.IsNullOrEmpty(_expression))
            _expression = "inv(";
        else if (EndsWithOperatorOrOpenParen())
            _expression += "inv(";
        else
            _expression = $"inv({_expression})";

        RefreshScreen();
    }

    private void BtnPercent_Click(object sender, RoutedEventArgs e)
    {
        if (_isErrorState) return;

        if (_hasEvaluated)
        {
            _expression = _lastResult + "%";
            _hasEvaluated = false;
            EvaluateCurrent(recordHistory: true);
            return;
        }

        if (!string.IsNullOrEmpty(_expression) && !EndsWithOperatorOrOpenParen())
        {
            _expression += "%";
            RefreshScreen();
        }
    }

    private void BtnNegate_Click(object sender, RoutedEventArgs e)
    {
        if (_isErrorState) return;

        if (_hasEvaluated)
        {
            if (double.TryParse(_lastResult, NumberStyles.Float, CultureInfo.InvariantCulture, out double val))
            {
                _lastResult = CalculatorEngine.FormatResult(-val);
                _expression = _lastResult;
                _hasEvaluated = false;
                RefreshScreen();
            }
            return;
        }

        if (string.IsNullOrEmpty(_expression))
        {
            _expression = "−";
            RefreshScreen();
            return;
        }

        if (_expression.StartsWith('−') && !HasTopLevelBinaryOperator(_expression[1..]))
        {
            _expression = _expression[1..];
        }
        else if (!HasTopLevelBinaryOperator(_expression))
        {
            _expression = "−" + _expression;
        }
        else
        {
            _expression = $"−({_expression})";
        }

        RefreshScreen();
    }

    private void BtnBackspace_Click(object sender, RoutedEventArgs e) =>
        Backspace();

    private void Backspace()
    {
        if (_isErrorState || _hasEvaluated)
        {
            ClearAll();
            return;
        }

        if (string.IsNullOrEmpty(_expression))
            return;

        // Trim trailing space-padded operator token like " + "
        if (_expression.EndsWith(' ') && _expression.Length >= 3)
        {
            _expression = _expression[..^3];
            RefreshScreen();
            return;
        }

        // Trim function prefix as a single unit (e.g. "sin(")
        string[] funcPrefixes = ["sqrt(", "sin(", "cos(", "tan(", "log(", "inv(", "ln(", "√("];
        foreach (string prefix in funcPrefixes)
        {
            if (_expression.EndsWith(prefix, StringComparison.Ordinal))
            {
                _expression = _expression[..^prefix.Length];
                RefreshScreen();
                return;
            }
        }

        _expression = _expression[..^1];
        RefreshScreen();
    }

    private void BtnClear_Click(object sender, RoutedEventArgs e) =>
        ClearAll();

    private void ClearAll()
    {
        _expression = string.Empty;
        _lastResult = "0";
        _hasEvaluated = false;
        _isErrorState = false;
        RefreshScreen();
    }

    private void BtnEquals_Click(object sender, RoutedEventArgs e) =>
        EvaluateCurrent(recordHistory: true);

    private void EvaluateCurrent(bool recordHistory)
    {
        if (string.IsNullOrWhiteSpace(_expression))
            return;

        string normalized = AutoCloseParentheses(_expression.Trim());

        try
        {
            double value = _engine.Evaluate(normalized, _angleMode);
            string formatted = CalculatorEngine.FormatResult(value);

            if (recordHistory)
            {
                _historyCounter++;
                _history.Insert(0, new HistoryEntry(_historyCounter, normalized, formatted, _angleMode, DateTime.Now));
                ToggleTape.Content = $"TAPE ({_history.Count})";
                UpdateEmptyTapeVisibility();
            }

            _expression = normalized;
            _lastResult = formatted;
            _hasEvaluated = true;
            _isErrorState = false;
            RefreshScreen();
        }
        catch (Exception ex)
        {
            _isErrorState = true;
            _hasEvaluated = false;
            TxtExpression.Text = normalized;
            TxtDisplay.Text = ex.Message;
            TxtDisplay.Foreground = ErrorTextBrush;
            TxtLiveTag.Visibility = Visibility.Collapsed;
        }
    }

    private void BtnCopy_Click(object sender, RoutedEventArgs e) =>
        CopyDisplayToClipboard();

    private void CopyDisplayToClipboard()
    {
        string valueToCopy = _isErrorState
            ? string.Empty
            : (_hasEvaluated ? _lastResult : TxtDisplay.Text.TrimStart('=', ' '));

        if (string.IsNullOrEmpty(valueToCopy))
            return;

        try
        {
            Clipboard.SetText(valueToCopy);
            BtnCopy.Content = "COPIED ✓";
            _copyResetTimer.Stop();
            _copyResetTimer.Start();
        }
        catch
        {
            // Clipboard may be locked momentarily by another process on Windows
        }
    }

    private void BtnMemoryClear_Click(object sender, RoutedEventArgs e)
    {
        _memoryValue = 0;
        UpdateMemoryBadge();
    }

    private void BtnMemoryRecall_Click(object sender, RoutedEventArgs e)
    {
        ResetIfErrorOrEvaluated(clearResult: true);
        _expression += CalculatorEngine.FormatResult(_memoryValue);
        RefreshScreen();
    }

    private void BtnMemoryAdd_Click(object sender, RoutedEventArgs e)
    {
        if (TryGetCurrentNumericValue(out double current))
        {
            _memoryValue += current;
            UpdateMemoryBadge();
        }
    }

    private void BtnMemorySub_Click(object sender, RoutedEventArgs e)
    {
        if (TryGetCurrentNumericValue(out double current))
        {
            _memoryValue -= current;
            UpdateMemoryBadge();
        }
    }

    private void UpdateMemoryBadge()
    {
        if (Math.Abs(_memoryValue) < 1e-12)
        {
            _memoryValue = 0;
            BadgeMemory.Visibility = Visibility.Collapsed;
        }
        else
        {
            TxtMemoryStatus.Text = $"M: {CalculatorEngine.FormatResult(_memoryValue)}";
            BadgeMemory.Visibility = Visibility.Visible;
        }
    }

    private void LstHistory_SelectionChanged(object sender, SelectionChangedEventArgs e)
    {
        if (LstHistory.SelectedItem is not HistoryEntry entry)
            return;

        _expression = entry.Result;
        _lastResult = entry.Result;
        _hasEvaluated = false;
        _isErrorState = false;
        LstHistory.SelectedItem = null;
        ToggleTape.IsChecked = false;
        RefreshScreen();
    }

    private void BtnClearHistory_Click(object sender, RoutedEventArgs e)
    {
        _history.Clear();
        _historyCounter = 0;
        ToggleTape.Content = "TAPE (0)";
        UpdateEmptyTapeVisibility();
    }

    private void UpdateEmptyTapeVisibility()
    {
        if (TxtEmptyTape != null)
            TxtEmptyTape.Visibility = _history.Count == 0 ? Visibility.Visible : Visibility.Collapsed;
    }

    private void RefreshScreen()
    {
        if (_isErrorState) return;

        if (_hasEvaluated)
        {
            TxtExpression.Text = $"{_expression} =";
            TxtDisplay.Text = _lastResult;
            TxtDisplay.Foreground = PrimaryTextBrush;
            TxtLiveTag.Visibility = Visibility.Collapsed;
            ExprScroller.ScrollToRightEnd();
            return;
        }

        if (string.IsNullOrEmpty(_expression))
        {
            TxtExpression.Text = string.Empty;
            TxtDisplay.Text = "0";
            TxtDisplay.Foreground = PrimaryTextBrush;
            TxtLiveTag.Visibility = Visibility.Collapsed;
            return;
        }

        TxtExpression.Text = _expression;
        ExprScroller.ScrollToRightEnd();

        string candidate = AutoCloseParentheses(_expression.Trim());
        bool isCompound = candidate.Any(c => c is '+' or '−' or '-' or '×' or '*' or '÷' or '/' or '^' or '%' or '(')
            || candidate.Contains('π')
            || candidate.Contains('√');

        if (isCompound && _engine.TryEvaluatePreview(candidate, _angleMode, out string preview))
        {
            TxtDisplay.Text = $"= {preview}";
            TxtDisplay.Foreground = LivePreviewBrush;
            TxtLiveTag.Visibility = Visibility.Visible;
        }
        else
        {
            TxtDisplay.Text = _expression;
            TxtDisplay.Foreground = PrimaryTextBrush;
            TxtLiveTag.Visibility = Visibility.Collapsed;
        }
    }

    private bool TryGetCurrentNumericValue(out double value)
    {
        if (_hasEvaluated && double.TryParse(_lastResult, NumberStyles.Float, CultureInfo.InvariantCulture, out value))
            return true;

        string candidate = AutoCloseParentheses(_expression.Trim());
        if (!string.IsNullOrEmpty(candidate))
        {
            try
            {
                value = _engine.Evaluate(candidate, _angleMode);
                return true;
            }
            catch
            {
                // Ignore incomplete expression
            }
        }

        value = 0;
        return false;
    }

    private void ResetIfErrorOrEvaluated(bool clearResult)
    {
        if (_isErrorState || (_hasEvaluated && clearResult))
        {
            _expression = string.Empty;
            _hasEvaluated = false;
            _isErrorState = false;
        }
    }

    private bool EndsWithOperatorOrOpenParen()
    {
        string trimmed = _expression.TrimEnd();
        if (trimmed.Length == 0) return false;
        char last = trimmed[^1];
        return last is '+' or '−' or '-' or '×' or '*' or '÷' or '/' or '^' or '(';
    }

    private bool EndsWithBinaryOperator(out int spanLength)
    {
        spanLength = 0;
        if (_expression.EndsWith(" + ", StringComparison.Ordinal)
            || _expression.EndsWith(" − ", StringComparison.Ordinal)
            || _expression.EndsWith(" × ", StringComparison.Ordinal)
            || _expression.EndsWith(" ÷ ", StringComparison.Ordinal))
        {
            spanLength = 3;
            return true;
        }

        if (_expression.EndsWith('^'))
        {
            spanLength = 1;
            return true;
        }

        return false;
    }

    private bool EndsWithValueToken()
    {
        if (string.IsNullOrEmpty(_expression)) return false;
        char last = _expression[^1];
        return char.IsDigit(last) || last is ')' or 'π' or 'e' or '%';
    }

    private string GetTrailingNumberSegment()
    {
        int i = _expression.Length - 1;
        while (i >= 0 && (char.IsDigit(_expression[i]) || _expression[i] == '.'))
            i--;
        return _expression[(i + 1)..];
    }

    private static bool HasTopLevelBinaryOperator(string expr)
    {
        int depth = 0;
        for (int i = 0; i < expr.Length; i++)
        {
            char c = expr[i];
            if (c == '(') depth++;
            else if (c == ')') depth--;
            else if (depth == 0 && i > 0 && c is '+' or '−' or '-' or '×' or '*' or '÷' or '/')
                return true;
        }
        return false;
    }

    private static string FormatParenthesizedIfNeeded(string value) =>
        value.StartsWith('-') || value.StartsWith('−') ? $"({value})" : value;

    private static string AutoCloseParentheses(string expr)
    {
        int open = expr.Count(c => c == '(');
        int close = expr.Count(c => c == ')');
        return open > close ? expr + new string(')', open - close) : expr;
    }

    private void Window_PreviewKeyDown(object sender, KeyEventArgs e)
    {
        bool ctrl = (Keyboard.Modifiers & ModifierKeys.Control) == ModifierKeys.Control;

        if (ctrl && e.Key == Key.C)
        {
            CopyDisplayToClipboard();
            e.Handled = true;
            return;
        }

        if (ctrl && e.Key == Key.H)
        {
            ToggleTape.IsChecked = !(ToggleTape.IsChecked == true);
            e.Handled = true;
            return;
        }

        if (e.Key == Key.Escape)
        {
            if (ToggleTape.IsChecked == true)
                ToggleTape.IsChecked = false;
            else
                ClearAll();
            e.Handled = true;
            return;
        }

        if (e.Key == Key.Enter)
        {
            EvaluateCurrent(recordHistory: true);
            e.Handled = true;
            return;
        }

        if (e.Key == Key.Back)
        {
            Backspace();
            e.Handled = true;
            return;
        }

        // Number keys (top row without Shift, and NumPad)
        if ((Keyboard.Modifiers & ModifierKeys.Shift) == 0 && e.Key >= Key.D0 && e.Key <= Key.D9)
        {
            AppendDigit(((int)(e.Key - Key.D0)).ToString(CultureInfo.InvariantCulture));
            e.Handled = true;
            return;
        }

        if (e.Key >= Key.NumPad0 && e.Key <= Key.NumPad9)
        {
            AppendDigit(((int)(e.Key - Key.NumPad0)).ToString(CultureInfo.InvariantCulture));
            e.Handled = true;
            return;
        }

        bool shift = (Keyboard.Modifiers & ModifierKeys.Shift) == ModifierKeys.Shift;

        switch (e.Key)
        {
            case Key.OemPeriod or Key.Decimal or Key.OemComma:
                AppendDecimal();
                e.Handled = true;
                break;
            case Key.Add:
                AppendOperator("+");
                e.Handled = true;
                break;
            case Key.OemPlus when shift:
                AppendOperator("+");
                e.Handled = true;
                break;
            case Key.OemPlus:
                EvaluateCurrent(recordHistory: true);
                e.Handled = true;
                break;
            case Key.Subtract or Key.OemMinus:
                AppendOperator("−");
                e.Handled = true;
                break;
            case Key.Multiply:
                AppendOperator("×");
                e.Handled = true;
                break;
            case Key.D8 when shift:
                AppendOperator("×");
                e.Handled = true;
                break;
            case Key.Divide or Key.OemQuestion:
                AppendOperator("÷");
                e.Handled = true;
                break;
            case Key.D6 when shift:
                AppendOperator("^");
                e.Handled = true;
                break;
            case Key.D5 when shift:
                BtnPercent_Click(this, new RoutedEventArgs());
                e.Handled = true;
                break;
            case Key.D9 when shift:
                AppendParen("(");
                e.Handled = true;
                break;
            case Key.D0 when shift:
                AppendParen(")");
                e.Handled = true;
                break;
        }
    }
}
