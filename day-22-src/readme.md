
# Jour 22 — La mémoire de l'Upside Down en C++

<br>

## Objectif

<br>

Lire et interpréter un fichier contenant des opérations particulières, gérer les références mémoire et calculer la somme des résultats valides.

## Fonctionnement

<br>

- Le programme lit le fichier `memory` ligne par ligne.
- Les opérations sont interprétées selon leur symbole :
  - `@` : multiplier par 3 puis ajouter 1.
  - `!` : inverser le signe puis soustraire 7.
  - `?` : diviser par 2 si pair, multiplier par 5 sinon.
  - `~` : calculer la racine carrée entière.
  - `#` : récupérer le résultat d'une ligne précédente.
  - `&` : additionner les carrés de deux valeurs.
- Les résultats sont stockés dans un `std::vector`.
- Les lignes invalides sont ignorées sans interrompre le programme.
- Les dépassements d'entiers sont vérifiés.
- Les résultats valides sont additionnés pour obtenir la somme finale.

## Résultat

<br>

Le programme a analysé 1 000 lignes et obtenu :

`TOTAL = 955444`

## Compilation et exécution

<br>

Le projet utilise C++17 et g++. Depuis ce dossier :

```bash
g++ -std=c++17 -Wall -Wextra main.cpp -o compilation
./compilation
```
