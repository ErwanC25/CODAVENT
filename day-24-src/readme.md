
# Jour 24 — Hello World en COBOL

<br>

## Objectif

<br>

Créer un programme COBOL qui affiche `HELLO WORLD` afin de déclencher symboliquement la faille découverte dans la mémoire de l'Upside Down lors du jour 23.

## Fonctionnement

<br>

- Le programme utilise le langage COBOL.
- `IDENTIFICATION DIVISION` permet d'identifier le programme.
- `PROGRAM-ID` définit le nom du programme.
- `PROCEDURE DIVISION` contient les instructions à exécuter.
- `DISPLAY` affiche le message `HELLO WORLD`.
- `STOP RUN` termine l'exécution du programme.

## Résultat

<br>

Le programme affiche :

```text
HELLO WORLD
```

Ce message correspond à la condition d'activation de la faille `MEM-FAIL` découverte au jour 23.

## Compilation et exécution

<br>

Le projet utilise GnuCOBOL 3.2.0.

Depuis ce dossier :

```bash
cobc -x -free main.cob -o compilation
./compilation
```
