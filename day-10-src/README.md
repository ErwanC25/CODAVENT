
# Chapitre 10 — La traque

Énoncé : [Calendrier de l’Avent CODA — jour 10](https://codadvent.fr/?day=10)

## Objectif

Analyser le journal [surveillance.log](./surveillance.log) afin de repérer les ouvertures de portail (`DANGER`), identifier les zones touchées, compter les occurrences et retrouver leur chronologie.

Chaque ligne contient une date, une zone et un état :

```text
2026-12-10T05:30:21Z HAWKINS-LAB DANGER
```

## Analyse du journal

Depuis le dossier `day-10-src` :

```bash
# Afficher les observations DANGER
grep ' DANGER$' surveillance.log

# Compter toutes les ouvertures
grep ' DANGER$' surveillance.log | wc -l

# Lister les zones concernées
grep ' DANGER$' surveillance.log | cut -d' ' -f2 | sort -u

# Compter les ouvertures par zone, de la plus fréquente à la moins fréquente
grep ' DANGER$' surveillance.log | cut -d' ' -f2 | sort | uniq -c | sort -nr

# Retrouver la première et la dernière apparition dans l'ordre chronologique
grep ' DANGER$' surveillance.log | sort -k1,1 | head -n1
grep ' DANGER$' surveillance.log | sort -k1,1 | tail -n1
```

Le format des dates (`AAAA-MM-JJ...`) permet de retrouver l’ordre chronologique en triant les lignes sur leur première colonne.

## Résultat

Le journal contient **5 000 observations**, dont **497 événements `DANGER`**. Les commandes ci-dessus donnent la répartition des événements par zone ainsi que leurs premières et dernières apparitions.
