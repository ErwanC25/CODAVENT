
# Chapitre 11 — Wall-U

Énoncé : [Calendrier de l’Avent CODA — jour 11](https://codadvent.fr/?day=11)

## Objectif

Refactorer le rover pour rendre son comportement prévisible et éviter que les lectures ne modifient son état.

L’exercice s’appuie notamment sur deux idées :

- **CQS (Command Query Separation)** : une commande modifie l’état ; une requête renvoie une information sans le modifier.
- **Fonction pure** : à entrées identiques, elle renvoie le même résultat et ne produit pas d’effet de bord.

## Commandes du rover

| Commande | Effet                                                                                                                          |
| -------- | ------------------------------------------------------------------------------------------------------------------------------ |
| `L`    | Tourner à gauche                                                                                                              |
| `R`    | Tourner à droite                                                                                                              |
| `M`    | Avancer d’une case dans la direction actuelle                                                                                 |
| `B`    | Reculer d’une case                                                                                                            |
| `S`    | Scanner la zone                                                                                                                |
| `T`    | Téléporter le rover à l’origine `(0, 0)`                                                                                 |
| `X`    | L’énoncé décrit une routine interne, mais elle n’est pas implémentée dans le code PHP actuel ; la commande est ignorée |

Le rover démarre en `(0, 0)` et regarde vers le nord (`N`).

## Problèmes repérés

Dans le code initial, `getPosition()` pouvait modifier les coordonnées au moment de les lire. Plusieurs méthodes de déplacement mélangeaient également deux responsabilités : elles modifiaient l’état du rover et renvoyaient le résultat d’un scan.

## Refactoring réalisé

- `turnLeft()`, `turnRight()`, `moveForward()`, `moveBackward()` et `teleport()` modifient l’état sans retourner de résultat.
- `getPosition()` renvoie les coordonnées sans les modifier.
- `scan($x, $y)` reçoit les coordonnées en paramètres et renvoie `DANGER` ou `SAFE` sans lire ni modifier l’état interne du rover.
- `execute()` interprète les commandes et met à jour le dernier résultat du scan après chaque commande reconnue.

## Lancer les tests

Depuis `day-11-src/php` :

```bash
composer test
```

Si les dépendances ne sont pas encore installées, lancer d’abord :

```bash
composer install
```

## Afficher le résultat du fichier de commandes

Depuis `day-11-src/php` :

```bash
php -r 'require "vendor/autoload.php"; $commands = file_get_contents("tests/resources/commands"); $rover = new \Rover\Rover(); print_r($rover->execute($commands));'
```

Résultat obtenu :

```text
Array
(
    [position] => Array
        (
            [x] => 24
            [y] => 4
        )

    [direction] => E
    [lastScan] => SAFE
)
```

## Ressources

- [Command Query Separation — Martin Fowler](https://martinfowler.com/bliki/CommandQuerySeparation.html)
- [Command Query Separation — DEV Community](https://dev.to/wallacefreitas/command-query-separation-cqs-a-guide-to-better-software-design-2jab)
- [Command–query separation — Wikipédia](https://en.wikipedia.org/wiki/Command%E2%80%93query_separation)
- [Pure function — Wikipédia](https://en.wikipedia.org/wiki/Pure_function)
