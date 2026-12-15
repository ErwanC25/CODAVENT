
# Jour 15 — ElfCloud RoutePlanner

## Objectif

Faire évoluer l’API ElfCloud en proposant deux expériences :

- **Gratuite** : le calcul attend 1,5 seconde et la réponse contient une publicité.
- **Premium** : le calcul répond sans cette attente ni publicité.

L’API reconnaît Premium grâce à l’un de ces moyens :

- le paramètre `?premium=true` ;
- l’en-tête `x-elf-premium: true` ;
- le cookie `premium=true`.

## Lancer le serveur

Depuis un terminal :

```bash
cd day-15-src/server
npm install
npm start
```


## Tester l’API

Laisse le serveur tourner dans un premier terminal. Dans un deuxième terminal, teste l’offre gratuite :

```bash
curl -X POST 'http://localhost:3000/api/route' \
  -H 'Content-Type: application/json' \
  -d '{"from":"Atelier Central","to":"Village des Lutins"}'
```


```bash
curl -X POST 'http://localhost:3000/api/route?premium=true' \
  -H 'Content-Type: application/json' \
  -d '{"from":"Atelier Central","to":"Village des Lutins"}'
```
