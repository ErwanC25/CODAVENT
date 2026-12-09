# Chapitre 9 — Les températures fracturées

Énoncé : [Calendrier de l’Avent CODA — jour 9](https://codadvent.fr/?day=9)

## Objectif

Lire le fichier `measures`, qui contient une séquence de trois températures par ligne, déterminer l’état de chaque séquence et compter le nombre de séquences dans chaque état.

## Règles utilisées

Les règles sont appliquées dans cet ordre :

1. **DANGER** : la première température est positive et la dernière est inférieure ou égale à la première moins 6.
2. **DORMANT** : les trois températures sont identiques et inférieures ou égales à zéro.
3. **STABLE** : les trois températures sont identiques et strictement positives.
4. Si les températures augmentent strictement, on calcule l’écart entre la plus grande et la plus petite :
   - écart supérieur à 10 : **OUVERTURE** ;
   - écart inférieur ou égal à 10 : **RÉVEIL**.
5. Toute séquence qui ne correspond à aucune règle est classée **STABLE**.

## Ma solution en C++

Le programme lit `measures` ligne par ligne, classe chaque séquence selon les règles ci-dessus, puis affiche le nombre de séquences dans chaque état.

## Compiler et lancer

Depuis le dossier `day-09-src` :

```bash
g++ -std=c++17 -Wall -Wextra -pedantic main.cpp -o main
./main
```

```text
DANGER: 20043
DORMANT: 20129
OUVERTURE: 19902
REVEIL: 19876
STABLE: 20049
```
