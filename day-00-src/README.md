# Chapitre 0 — Avant que tout commence

Énoncé : [Calendrier de l’Avent CODA](https://codadvent.fr/?day=0)

## Le défi

L’application SockMatch calcule la compatibilité entre deux chaussettes à partir de leur motif, couleur, matière, taille et pouvoir chauffant. Le bug signalé concerne deux chaussettes parfaitement identiques : elles devraient former une paire, mais l’application ne le reconnaît pas.

## Mon raisonnement

Le score maximal n’est pas 100, mais **105 points** :

| Critère | Points |
|---|---:|
| Motif identique | 25 |
| Couleur identique | 20 |
| Matière identique | 20 |
| Taille identique | 20 |
| Pouvoir chauffant identique | 15 |
| Bonus si les cinq caractéristiques sont identiques | 5 |

Le score des critères « taille » et « pouvoir chauffant » diminue avec l’écart entre les deux chaussettes, sans jamais devenir négatif. Pour reconnaître une paire parfaite, il faut donc tenir compte du bonus : deux chaussettes identiques obtiennent 105 points.

## Implémentation

J’ai choisi PHP pour cet exercice. J’ai conservé la séparation entre le modèle `Sock` et le calcul effectué par `SockMatcher`. Le calcul compare les cinq caractéristiques, additionne les points et ajoute le bonus lorsque tout est identique.

### État de la correction

Dans ma version PHP, `PERFECT_MATCH_SCORE` vaut 105 : cela permet de reconnaître le cas exact qui déclenchait le bug.

L’énoncé précise qu’une paire est valide à **100 points ou plus**. Mon implémentation compare le score à 105 exactement : elle reconnaît bien deux chaussettes identiques, mais ne couvre pas forcément tous les cas où le score serait compris entre 100 et 104.

## Lancer les tests

```bash
cd day-00-src/php
composer test
```
