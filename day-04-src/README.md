# Chapitre 4 — Un rythme instable

## Objectif

Afficher le son de chaque clochette, de `1` jusqu’au nombre `n` saisi.

## Règles

Chaque clochette émet `DING`. On ajoute ensuite :

- `DONG` si son numéro est pair ;
- `CLANG` si son numéro est un multiple de 4.

Les sons sont séparés par des tirets, dans cet ordre. Par exemple, la clochette numéro 4 émet `DING-DONG-CLANG`.

## Ma solution en C

Le programme lit `n`, puis parcourt les numéros de clochettes avec une boucle. L’opérateur `%` donne le reste d’une division : si `clochette % 2 == 0`, le numéro est pair ; si `clochette % 4 == 0`, c’est un multiple de 4.

Le fichier `clochettes` contient la sortie attendue. Le programme ne le lit pas : il sert seulement à vérifier le résultat.

## Compiler et tester

Depuis ce dossier :

```bash
printf "10000\n" | ./programme > resultat.txt
diff -u clochettes resultat.txt