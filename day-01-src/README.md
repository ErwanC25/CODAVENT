# Chapitre 1 — Le message sous la surface

Énoncé : [Calendrier de l’Avent CODA](https://codadvent.fr/?day=1)

## Le défi

Le fichier `message` contient une suite de groupes binaires. Chaque groupe représente un octet qu’il faut convertir en caractère pour reconstituer le message.

## Mon raisonnement

J’ai traité le contenu comme une suite d’octets :

1. je lis le fichier et sépare les groupes binaires avec les espaces ;
2. je convertis chaque groupe de la base 2 en une valeur comprise entre 0 et 255 ;
3. je rassemble les valeurs dans leur ordre d’origine ;
4. je décode les octets en UTF-8 pour obtenir le texte, y compris les caractères accentués.

## Mes solutions

### Python

Dans `message.py`, `int(groupe, 2)` convertit chaque groupe binaire. Les valeurs sont ajoutées à un `bytearray`, puis l’ensemble est décodé en UTF-8.

```bash
python3 message.py
```

### C

Dans `message.c`, `fscanf` lit les groupes binaires, `strtol` les convertit en base 2 et les valeurs sont stockées comme octets dans un tableau terminé par `'\0'`. L’affichage du tableau reconstitue le message.

```bash
gcc message.c -o message_en_c
./message_en_c
```

Les deux commandes doivent être lancées depuis `day-01-src`, car les programmes ouvrent le fichier `message` par son nom relatif.
