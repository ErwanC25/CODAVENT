
# Chapitre 7 — Une disparition ?

Énoncé : [Calendrier de l’Avent CODA](https://codadvent.fr/?day=7)

## Le défi

Les événements de l’atelier semblaient incohérents : l’heure de déconnexion de Tiko était décalée par rapport aux autres événements.

En PHP, `logout()` utilisait un fuseau horaire différent (`Australia/Sydney`), tandis que les autres événements utilisaient le fuseau horaire par défaut. Cela pouvait décaler l’heure affichée.

## Ma correction

Dans `php/src/workshop/Workshop.php`, tous les événements utilisent maintenant `new DateTimeImmutable()` sans fuseau imposé. Ils sont donc enregistrés avec le même fuseau par défaut de PHP.

## Lancer les tests

Depuis `day-07-src/php` :

```bash
composer test
```
