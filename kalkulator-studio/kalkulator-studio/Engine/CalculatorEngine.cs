using System.Globalization;

namespace KalkulatorStudio.Engine;

/// <summary>
/// Evaluates mathematical expressions with operator precedence, parentheses,
/// trigonometric/logarithmic functions, constants, and percentage suffix.
/// </summary>
public sealed class CalculatorEngine
{
    private const double TrigZeroEpsilon = 1e-12;

    public double Evaluate(string expression, AngleMode angleMode = AngleMode.Degrees)
    {
        if (string.IsNullOrWhiteSpace(expression))
            return 0;

        var tokens = Tokenize(expression);
        if (tokens.Count == 0)
            return 0;

        var parser = new Parser(tokens, angleMode);
        double result = parser.ParseExpression();

        if (!parser.IsAtEnd)
            throw new FormatException("Ekspresi matematika tidak valid.");

        if (double.IsNaN(result) || double.IsInfinity(result))
            throw new ArithmeticException("Hasil berada di luar batas perhitungan.");

        return result == 0 ? 0 : result;
    }

    public bool TryEvaluatePreview(string expression, AngleMode angleMode, out string formattedResult)
    {
        formattedResult = string.Empty;
        if (string.IsNullOrWhiteSpace(expression))
            return false;

        try
        {
            double value = Evaluate(expression, angleMode);
            formattedResult = FormatResult(value);
            return true;
        }
        catch
        {
            return false;
        }
    }

    public static string FormatResult(double value)
    {
        if (double.IsNaN(value) || double.IsInfinity(value))
            return "Error";

        if (Math.Abs(value) == 0)
            return "0";

        return value.ToString("G12", CultureInfo.InvariantCulture);
    }

    private static double ToRadians(double value, AngleMode mode) =>
        mode == AngleMode.Degrees ? value * Math.PI / 180.0 : value;

    private static double SnapTrigZero(double value) =>
        Math.Abs(value) < TrigZeroEpsilon ? 0 : value;

    private enum TokenKind
    {
        Number,
        Identifier,
        Plus,
        Minus,
        Multiply,
        Divide,
        Power,
        Percent,
        LeftParen,
        RightParen
    }

    private readonly record struct Token(TokenKind Kind, string Text, double NumberValue = 0);

    private static List<Token> Tokenize(string input)
    {
        var tokens = new List<Token>();
        int i = 0;

        while (i < input.Length)
        {
            char c = input[i];

            if (char.IsWhiteSpace(c))
            {
                i++;
                continue;
            }

            if (char.IsDigit(c) || c == '.')
            {
                int start = i;
                bool seenDot = false;
                while (i < input.Length && (char.IsDigit(input[i]) || input[i] == '.'))
                {
                    if (input[i] == '.')
                    {
                        if (seenDot)
                            throw new FormatException("Format angka desimal tidak valid.");
                        seenDot = true;
                    }
                    i++;
                }

                // Handle scientific notation like 1e-5 or 2.5E+3
                if (i < input.Length && (input[i] == 'e' || input[i] == 'E'))
                {
                    int expPos = i + 1;
                    if (expPos < input.Length && (input[expPos] == '+' || input[expPos] == '-'))
                        expPos++;
                    if (expPos < input.Length && char.IsDigit(input[expPos]))
                    {
                        i = expPos;
                        while (i < input.Length && char.IsDigit(input[i]))
                            i++;
                    }
                }

                string raw = input[start..i];
                if (!double.TryParse(raw, NumberStyles.Float, CultureInfo.InvariantCulture, out double num))
                    throw new FormatException($"Angka tidak valid: {raw}");

                tokens.Add(new Token(TokenKind.Number, raw, num));
                continue;
            }

            if (char.IsLetter(c) || c == 'π' || c == '√')
            {
                if (c == 'π')
                {
                    tokens.Add(new Token(TokenKind.Identifier, "pi"));
                    i++;
                    continue;
                }

                if (c == '√')
                {
                    tokens.Add(new Token(TokenKind.Identifier, "sqrt"));
                    i++;
                    continue;
                }

                int start = i;
                while (i < input.Length && (char.IsLetterOrDigit(input[i])))
                    i++;

                string ident = input[start..i].ToLowerInvariant();
                tokens.Add(new Token(TokenKind.Identifier, ident));
                continue;
            }

            switch (c)
            {
                case '+':
                    tokens.Add(new Token(TokenKind.Plus, "+"));
                    break;
                case '-':
                case '−':
                    tokens.Add(new Token(TokenKind.Minus, "-"));
                    break;
                case '*':
                case '×':
                    tokens.Add(new Token(TokenKind.Multiply, "*"));
                    break;
                case '/':
                case '÷':
                    tokens.Add(new Token(TokenKind.Divide, "/"));
                    break;
                case '^':
                    tokens.Add(new Token(TokenKind.Power, "^"));
                    break;
                case '%':
                    tokens.Add(new Token(TokenKind.Percent, "%"));
                    break;
                case '(':
                    tokens.Add(new Token(TokenKind.LeftParen, "("));
                    break;
                case ')':
                    tokens.Add(new Token(TokenKind.RightParen, ")"));
                    break;
                default:
                    throw new FormatException($"Karakter tidak dikenali: '{c}'");
            }

            i++;
        }

        return InsertImplicitMultiplication(tokens);
    }

    private static List<Token> InsertImplicitMultiplication(List<Token> raw)
    {
        if (raw.Count < 2)
            return raw;

        var result = new List<Token>(raw.Count + 4) { raw[0] };

        for (int i = 1; i < raw.Count; i++)
        {
            var prev = raw[i - 1];
            var curr = raw[i];

            bool prevEndsValue = prev.Kind is TokenKind.Number or TokenKind.RightParen or TokenKind.Percent
                || (prev.Kind == TokenKind.Identifier && IsConstant(prev.Text));

            bool currStartsValue = curr.Kind is TokenKind.Number or TokenKind.LeftParen or TokenKind.Identifier;

            if (prevEndsValue && currStartsValue)
                result.Add(new Token(TokenKind.Multiply, "*"));

            result.Add(curr);
        }

        return result;
    }

    private static bool IsConstant(string name) => name is "pi" or "e";

    private sealed class Parser
    {
        private readonly List<Token> _tokens;
        private readonly AngleMode _angleMode;
        private int _pos;

        public Parser(List<Token> tokens, AngleMode angleMode)
        {
            _tokens = tokens;
            _angleMode = angleMode;
        }

        public bool IsAtEnd => _pos >= _tokens.Count;

        private Token Peek() => _tokens[_pos];

        private Token Advance() => _tokens[_pos++];

        private bool Match(TokenKind kind)
        {
            if (!IsAtEnd && Peek().Kind == kind)
            {
                _pos++;
                return true;
            }
            return false;
        }

        public double ParseExpression()
        {
            double value = ParseTerm();
            while (!IsAtEnd)
            {
                if (Match(TokenKind.Plus))
                    value += ParseTerm();
                else if (Match(TokenKind.Minus))
                    value -= ParseTerm();
                else
                    break;
            }
            return value;
        }

        private double ParseTerm()
        {
            double value = ParseUnary();
            while (!IsAtEnd)
            {
                if (Match(TokenKind.Multiply))
                    value *= ParseUnary();
                else if (Match(TokenKind.Divide))
                {
                    double divisor = ParseUnary();
                    if (divisor == 0)
                        throw new DivideByZeroException("Tidak dapat membagi dengan nol.");
                    value /= divisor;
                }
                else
                    break;
            }
            return value;
        }

        private double ParseUnary()
        {
            if (Match(TokenKind.Plus))
                return ParseUnary();
            if (Match(TokenKind.Minus))
                return -ParseUnary();
            return ParsePower();
        }

        private double ParsePower()
        {
            double left = ParsePostfix();
            if (Match(TokenKind.Power))
            {
                double right = ParseUnary();
                return Math.Pow(left, right);
            }
            return left;
        }

        private double ParsePostfix()
        {
            double value = ParsePrimary();
            while (Match(TokenKind.Percent))
                value /= 100.0;
            return value;
        }

        private double ParsePrimary()
        {
            if (IsAtEnd)
                throw new FormatException("Ekspresi belum lengkap.");

            var token = Advance();

            switch (token.Kind)
            {
                case TokenKind.Number:
                    return token.NumberValue;

                case TokenKind.LeftParen:
                {
                    double inner = ParseExpression();
                    if (!Match(TokenKind.RightParen))
                        throw new FormatException("Tanda kurung tutup ')' tidak ditemukan.");
                    return inner;
                }

                case TokenKind.Identifier:
                    return EvaluateIdentifier(token.Text);

                default:
                    throw new FormatException($"Token tidak terduga: '{token.Text}'");
            }
        }

        private double EvaluateIdentifier(string name)
        {
            if (name == "pi") return Math.PI;
            if (name == "e") return Math.E;

            if (!Match(TokenKind.LeftParen))
                throw new FormatException($"Fungsi '{name}' memerlukan tanda kurung '('.");

            double arg = ParseExpression();

            if (!Match(TokenKind.RightParen))
                throw new FormatException($"Tanda kurung tutup ')' untuk '{name}' tidak ditemukan.");

            return name switch
            {
                "sin" => SnapTrigZero(Math.Sin(ToRadians(arg, _angleMode))),
                "cos" => SnapTrigZero(Math.Cos(ToRadians(arg, _angleMode))),
                "tan" => EvaluateTan(arg),
                "sqrt" => EvaluateSqrt(arg),
                "log" => EvaluateLog10(arg),
                "ln" => EvaluateLn(arg),
                "abs" => Math.Abs(arg),
                "sq" => arg * arg,
                "inv" => arg == 0
                    ? throw new DivideByZeroException("Tidak dapat membagi dengan nol.")
                    : 1.0 / arg,
                _ => throw new FormatException($"Fungsi tidak dikenali: '{name}'")
            };
        }

        private double EvaluateTan(double value)
        {
            double rad = ToRadians(value, _angleMode);
            if (Math.Abs(Math.Cos(rad)) < TrigZeroEpsilon)
                throw new ArithmeticException("Nilai tan tidak terdefinisi pada sudut ini.");
            return SnapTrigZero(Math.Tan(rad));
        }

        private static double EvaluateSqrt(double value)
        {
            if (value < 0)
                throw new ArgumentException("Tidak dapat menghitung akar dari bilangan negatif.");
            return Math.Sqrt(value);
        }

        private static double EvaluateLog10(double value)
        {
            if (value <= 0)
                throw new ArgumentException("Nilai harus lebih besar dari nol untuk fungsi log.");
            return Math.Log10(value);
        }

        private static double EvaluateLn(double value)
        {
            if (value <= 0)
                throw new ArgumentException("Nilai harus lebih besar dari nol untuk fungsi ln.");
            return Math.Log(value);
        }
    }
}
