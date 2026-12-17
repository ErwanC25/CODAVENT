
# Jour 17 — Le signal sous la tempête

resolution : C#

## Objectif

Évaluer la qualité des tests du détecteur Mind Flayer avec le **mutation testing**.

Le code de production était déjà couvert par les tests. L’exercice montre toutefois qu’une couverture élevée ne garantit pas que les tests détectent les erreurs.

## Travail réalisé

J’ai ajouté des tests pour vérifier plusieurs cas limites et règles du détecteur, notamment :

- un payload de longueur minimale ;
- une énergie exactement égale à 100 ;
- les seuils d’énergie pour les chiffres ;
- un signal dont l’énergie atteint zéro ;
- les lettres minuscules.

J’ai ensuite lancé Stryker pour modifier automatiquement le code et vérifier si les tests détectaient ces changements.

## Résultat

Le score de mutation obtenu est de **95,92 %**.

Tous les mutants n’ont pas été tués : certains ont survécu, ce qui indique que la suite de tests peut encore être améliorée. Malgré cela, les tests ont évolué et couvrent davantage de cas qu’au départ.

## Lancer les tests

Depuis le dossier `c#` :

```bash
dotnet test Detector.slnx
```
