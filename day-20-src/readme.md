
# Jour 20 — Stéganographie LSB en Java

## Objectif

Cacher puis retrouver un message dans une image en modifiant les bits de poids faible des couleurs RGB.

## Fonctionnement

- Les 32 premiers pixels stockent la longueur du message, un bit par pixel.
- Les bits du message sont ensuite rangés dans les canaux rouge, vert et bleu des pixels suivants.
- Le texte est encodé et décodé en UTF-8.

La classe `lsb.Image` fournit deux méthodes :

- `encodeMessage(image, message)` retourne une nouvelle image avec le message caché.
- `decodeMessage(image)` récupère le message caché.

## Lancer les tests

Le projet utilise Java 25 et Maven. Depuis ce dossier :

```bash
"$HOME/.local/opt/apache-maven-3.10.3/bin/mvn" test || mvn test 
```
