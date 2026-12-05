# Chapitre 5 — Un classement sous influence

## Objectif

Retourner les trois meilleurs elfes de chaque atelier selon leur score total.

## Les données

La base [workshops.db](./workshops.db) contient :

- `elves` : les elfes et leurs ateliers ;
- `productions` : les quantités produites et les scores de qualité ;
- `production_dates` : les dates de production.

## Ma solution

J’ai créé une requête dans [solution.sql](./solution.sql).

- `SUM(quantity * quality_score)` calcule le score total de chaque elfe ;
- `MAX(produced_at)` retrouve sa dernière date de production ;
- `PARTITION BY workshop` crée un classement séparé pour chaque atelier ;
- `ORDER BY total_score DESC` trie les elfes du meilleur score au plus faible ;
- `ROW_NUMBER()` attribue une position à chaque elfe ;
- `WHERE position <= 3` conserve uniquement les trois premiers.

## Exécution

Depuis la racine du projet :

```bash
sqlite3 day-05-src/workshops.db < day-05-src/solution.sql
```
