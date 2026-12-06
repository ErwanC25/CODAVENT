namespace GQS;

using System.Linq.Expressions;
using Map = Dictionary<char, int>;

public static class ParserExtensions
{
    private static readonly Map Symbols = new()
    {
        {'☃', -2},
        {'❄', -1},
        {'0', 0},
        {'*', 1},
        {'✦', 2}
    };

    private static int ParseToDecimal(string input)
    {
        var decimalValue = 0;

        for (var index = 0; index < input.Length; index++)
        {
            var charIndex = input.Length - 1 - index;
            var character = input[charIndex];

            if (!Symbols.TryGetValue(character, out var symbolValue))
            {
                throw new FormatException($"Symbole GQS invalide : {character}");
            }

            decimalValue += symbolValue * (int)Math.Pow(5, index);
        }
        
        return decimalValue;
    }

    public static int ToDecimal(this string input) => ParseToDecimal(input);
}