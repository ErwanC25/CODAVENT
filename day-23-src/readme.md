
# Jour 23 — Trouver la faille en C++

<br>

## Objectif

<br>

Analyser un fichier JSON contenant des milliers d'objets reliés entre eux afin d'identifier les entités importantes, leurs connexions et une faille cachée dans la mémoire de l'Upside Down.

## Fonctionnement

<br>

- Le programme charge le fichier `memory.json` avec la bibliothèque `nlohmann/json`.
- Il parcourt les 50 006 objets présents dans le fichier.
- Il identifie et compte les entités de type `ENTITY`.
- Il recherche l'entité possédant le plus de connexions dans `links`.
- Il recherche les entités contenant l'attribut `weakness: true`.
- Il identifie les objets dont le nom contient `flaw`.
- Il explore les connexions de la faille pour retrouver les entités associées et comprendre son activation.

## Résultat

<br>

L'analyse du fichier a permis d'obtenir :

- **Objets analysés :** 50 006
- **Entités ENTITY :** 12 567
- **Entité avec le plus de connexions :** Vecna (3 connexions)
- **Entités avec weakness: true :** 0
- **Faille découverte :** The Flaw (`MEM-FAIL`)

La faille possède le déclencheur `HELLO_WORLD`.

L'entité `MEM-HELLO`, nommée `Hello World Event`, contient la condition :

```python
print('Hello World')
```

Cette condition peut être reproduite en C++ avec :

```cpp
std::cout << "Hello World" << std::endl;
```

<br>

## Compilation et exécution

<br>

Le projet utilise C++17, g++ et la bibliothèque `nlohmann/json`.

Depuis ce dossier :

```bash
g++ -std=c++17 -Wall -Wextra main.cpp -o compilation
./compilation
```
