using KalkulatorStudio.Engine;

var engine = new CalculatorEngine();
int passed = 0;
int failed = 0;

void AssertNear(string name, double expected, Func<double> action, double tol = 1e-9)
{
    try
    {
        double actual = action();
        if (Math.Abs(actual - expected) <= tol)
        {
            passed++;
        }
        else
        {
            failed++;
            Console.WriteLine($"FAIL [{name}]: expected {expected}, got {actual}");
        }
    }
    catch (Exception ex)
    {
        failed++;
        Console.WriteLine($"FAIL [{name}]: unexpected exception {ex.GetType().Name}: {ex.Message}");
    }
}

void AssertThrows<TException>(string name, Action action) where TException : Exception
{
    try
    {
        action();
        failed++;
        Console.WriteLine($"FAIL [{name}]: expected {typeof(TException).Name}, but succeeded");
    }
    catch (TException)
    {
        passed++;
    }
    catch (Exception ex)
    {
        failed++;
        Console.WriteLine($"FAIL [{name}]: expected {typeof(TException).Name}, got {ex.GetType().Name}");
    }
}

// Basic arithmetic & precedence
AssertNear("addition", 15, () => engine.Evaluate("7 + 8"));
AssertNear("precedence", 14, () => engine.Evaluate("2 + 3 × 4"));
AssertNear("parentheses", 20, () => engine.Evaluate("(2 + 3) × 4"));
AssertNear("unicode ops", 2.5, () => engine.Evaluate("5 ÷ 2"));
AssertNear("unary negative", -4, () => engine.Evaluate("-2^2"));
AssertNear("grouped negative power", 4, () => engine.Evaluate("(-2)^2"));
AssertNear("negative exponent", 0.25, () => engine.Evaluate("2^-2"));
AssertNear("right associative power", 512, () => engine.Evaluate("2^3^2"));
AssertNear("percent", 0.5, () => engine.Evaluate("50%"));
AssertNear("implicit mult paren", 14, () => engine.Evaluate("2(3+4)"));
AssertNear("implicit mult const", 2 * Math.PI, () => engine.Evaluate("2π"));

// Scientific (Degrees)
AssertNear("sin 30 deg", 0.5, () => engine.Evaluate("sin(30)", AngleMode.Degrees));
AssertNear("cos 60 deg", 0.5, () => engine.Evaluate("cos(60)", AngleMode.Degrees));
AssertNear("cos 90 deg", 0, () => engine.Evaluate("cos(90)", AngleMode.Degrees));
AssertNear("tan 45 deg", 1, () => engine.Evaluate("tan(45)", AngleMode.Degrees));

// Scientific (Radians)
AssertNear("sin pi/2 rad", 1, () => engine.Evaluate("sin(π÷2)", AngleMode.Radians));
AssertNear("cos pi rad", -1, () => engine.Evaluate("cos(π)", AngleMode.Radians));

// Logarithms, sqrt, sq, inv, abs
AssertNear("sqrt 144", 12, () => engine.Evaluate("√(144)"));
AssertNear("log10 1000", 3, () => engine.Evaluate("log(1000)"));
AssertNear("ln e", 1, () => engine.Evaluate("ln(e)"));
AssertNear("sq 9", 81, () => engine.Evaluate("sq(9)"));
AssertNear("inv 4", 0.25, () => engine.Evaluate("inv(4)"));
AssertNear("abs -42", 42, () => engine.Evaluate("abs(-42)"));

// Error cases
AssertThrows<DivideByZeroException>("div zero", () => engine.Evaluate("10 ÷ 0"));
AssertThrows<ArgumentException>("sqrt negative", () => engine.Evaluate("sqrt(-9)"));
AssertThrows<ArgumentException>("log zero", () => engine.Evaluate("log(0)"));
AssertThrows<ArgumentException>("ln negative", () => engine.Evaluate("ln(-1)"));
AssertThrows<ArithmeticException>("tan 90 deg", () => engine.Evaluate("tan(90)", AngleMode.Degrees));
AssertThrows<FormatException>("unbalanced paren", () => engine.Evaluate("(2 + 3"));

// Formatting
if (CalculatorEngine.FormatResult(-0.0) == "0" &&
    CalculatorEngine.FormatResult(0.49999999999999994) == "0.5")
{
    passed++;
}
else
{
    failed++;
    Console.WriteLine("FAIL [formatting]");
}

Console.WriteLine($"Tests finished: {passed} passed, {failed} failed.");
return failed == 0 ? 0 : 1;
