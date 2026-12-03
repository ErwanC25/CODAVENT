# Chapitre 2 — Le registre corrompu

Énoncé : [Calendrier de l’Avent CODA](https://codadvent.fr/?day=2)

## Le défi

Le code du registre fonctionne, mais ses noms ont été remplacés par des noms peu explicites. Le but est de lui redonner du sens sans modifier son comportement, sa logique ni les tests.

## Ce que fait la fonction

La fonction reçoit une chaîne de signes :

- `+` compte comme un signe positif ;
- `-` compte comme un signe négatif ;
- toute autre valeur rend le résultat invalide ;
- une chaîne vide ou `null` renvoie `false`.

Après avoir parcouru la chaîne, le résultat est `true` uniquement si les `+` sont plus nombreux que les `-`. Une égalité renvoie donc `false`.

## Ma démarche en PHP

J’ai choisi PHP pour cet exercice et conservé la logique du programme : les caractères sont parcourus un par un, les deux signes sont comptés, et un caractère inattendu invalide immédiatement la chaîne.

J’ai rendu les noms des variables plus explicites : `$signs`, `$plusCount`, `$minusCount`, `$input` et `$currentSign`. La classe `A` et la méthode `B` restent telles quelles afin de conserver l’interface appelée par les tests. Les tests couvrent notamment les valeurs vides, les caractères invalides, les égalités et les chaînes longues.

## Lancer les tests

```bash
cd day-02-src/php
composer test
```
