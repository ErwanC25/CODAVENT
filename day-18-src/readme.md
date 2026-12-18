
# Jour 18 — Une brèche dans la réalité C#

## Objectif

Refactorer le chargement des cadeaux pour que les erreurs soient explicites et ne soient plus signalées par des exceptions.

Le parcours comprend trois étapes :

1. retrouver le cadeau souhaité par l’enfant ;
2. vérifier que le cadeau a été fabriqué ;
3. récupérer le cadeau dans l’inventaire.

## Solution

La méthode `LoadGiftsInSleigh` renvoie un `LoadResult` :

- en cas de succès, il contient le traîneau préparé ;
- en cas d’échec, il contient un message indiquant l’étape qui a échoué.

Les erreurs possibles sont : cadeau absent de la liste de souhaits, cadeau non fabriqué ou cadeau introuvable dans l’inventaire.

## Tests

Les tests vérifient le chargement réussi ainsi que chacun des trois cas d’échec. Ils contrôlent le résultat et son message, plutôt que d’attendre une exception.

Pour lancer les tests depuis le dossier `c#` :

```bash
dotnet test
```
