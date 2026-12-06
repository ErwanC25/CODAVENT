
# Chapitre 6 — Un système trop fragile…

## Objectif

Convertir les lignes GQS valides en nombres décimaux, calculer leur moyenne et signaler les lignes contenant des symboles inconnus. Une ligne invalide ne doit pas interrompre le traitement.

## Règles du système GQS

Le système utilise les puissances de 5 :

| Symbole | Valeur |
| ------- | -----: |
| `☃`  |     -2 |
| `❄`  |     -1 |
| `0`   |      0 |
| `*`   |      1 |
| `✦`  |      2 |

Par exemple, `✦*0❄` vaut `(2 × 125) + (1 × 25) + (0 × 5) + (-1)`, soit `274`.

## Mes solutions

Le fichier de données [gqs.txt](./gqs.txt) est traité avec deux implémentations :

- En PHP, [Parser.php](./php/src/GQS/Parser.php) convertit une ligne. [process.php](./php/process.php) parcourt le fichier, calcule la moyenne des lignes valides et affiche les lignes invalides.
- En C#, [Parser.cs](./c%23/GQS/Parser.cs) convertit une ligne. Le programme [Program.cs](./c%23/GQS.App/Program.cs) effectue le traitement du fichier et affiche la moyenne et les lignes invalides.

## Exécuter les tests

Tests PHP, depuis `day-06-src/php` :

```bash
composer test
```

Tests C#, depuis `day-06-src/c#` :

```bash
dotnet test
```

## Exécuter les programmes

PHP, depuis `day-06-src/php` :

```bash
php process.php ../gqs.txt
```

C#, depuis `day-06-src/c#` :

```bash
dotnet run --project GQS.App -- ../gqs.txt
```
