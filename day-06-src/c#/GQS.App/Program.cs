using System.Globalization;
using GQS;

if (args.Length != 1)
{
    Console.Error.WriteLine("Indique le chemin du fichier gqs.txt.");
    return 1;
}

long total = 0;
var nombreValide = 0;
var lignesInvalides = new List<(int Numero, string Texte)>();
var numeroLigne = 0;

foreach(var ligne in File.ReadLines(args[0]))
{
    numeroLigne++;

    try
    {
        total += ligne.ToDecimal();
        nombreValide++;
    } 
    catch (FormatException)
    {
        lignesInvalides.Add((numeroLigne, ligne));
    }
}

if(nombreValide == 0)
{
    Console.Error.WriteLine("Aucune ligne GQS valide à calculer.");
    return 1;
}

var moyenne = (double)total / nombreValide;
Console.WriteLine(
    $"Moyenne des GQS valides : {moyenne.ToString("0.0", CultureInfo.InvariantCulture)}"
);
Console.WriteLine();
Console.WriteLine($"{lignesInvalides.Count} ligne à corriger :");

foreach(var invalide in lignesInvalides)
{
    Console.WriteLine($"    Ligne {invalide.Numero} : {invalide.Texte}");
}

return 0;