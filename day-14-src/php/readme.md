
# Chapitre 14 — Une histoire de performance…

Énoncé : [Calendrier de l’Avent CODA — jour 14](https://codadvent.fr/?day=14)

## Objectif

Valider les codes d’authentification des traîneaux, puis rendre le validateur plus clair et plus rapide sans changer les règles métier.

Le fichier [codes](./codes) contient un million de codes. L’énoncé annonce **499 718 codes valides**.

## Règles de validation

Un code est valide s’il respecte toutes ces conditions :

- il commence par `ELF-` ;
- il contient exactement trois blocs après le préfixe ;
- chaque bloc commence par deux lettres majuscules suivies de deux chiffres ;
- le dernier bloc se termine par `X` ou `Z` ;
- la somme des six chiffres détermine la lettre finale :
  - somme paire : `X` ;
  - somme impaire : `Z`.

Exemples :

```text
ELF-AB12-CD34-EF56Z  valide : somme impaire (21), donc Z
ELF-AB12-CD34-EF56X  invalide : la somme est impaire, donc la lettre devrait être Z
```

## Solution PHP

Le validateur se trouve dans [Sleigh.php](./php/src/Authentication/Sleigh.php). Il vérifie le préfixe et les blocs, additionne les chiffres, puis contrôle la lettre finale.

## Vérifier quelques codes

Depuis le dossier `day-14-src/php` :

```bash
php -r 'require "vendor/autoload.php"; var_dump(Authentication\Sleigh::isValidCode("ELF-AB12-CD34-EF56Z"));'
```

Le résultat attendu est `bool(true)`.

```bash
php -r 'require "vendor/autoload.php"; var_dump(Authentication\Sleigh::isValidCode("ELF-AB12-CD34-EF56X"));'
```

Le résultat attendu est `bool(false)`.

## Compter les codes valides du fichier

Depuis `day-14-src/php` :

```bash
php -r 'require "vendor/autoload.php"; $file = fopen("../codes", "r"); $total = 0; $valid = 0; while (($line = fgets($file)) !== false) { $total++; if (Authentication\Sleigh::isValidCode(trim($line))) $valid++; } fclose($file); echo "Total : $total\nCodes valides : $valid\n";'
```

Le résultat attendu est **499 718 codes valides**.

## Tests automatisés

La commande `composer test` est configurée pour lancer Pest. Pour l’instant, il n’y a pas de dossier `php/tests`, donc Pest indique que le répertoire de tests est introuvable. Il faut créer ce dossier et y ajouter un fichier de tests, par exemple `SleighTest.php`, avant que `composer test` puisse fonctionner.

## Ressources

- [JMH — Java](https://github.com/openjdk/jmh)
- [BenchmarkDotNet — C#](https://benchmarkdotnet.org/)
- [Benchmark.js — JavaScript](https://benchmarkjs.com/)
