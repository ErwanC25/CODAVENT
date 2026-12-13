
# Chapitre 13 — The Upside Rover

Énoncé : [Calendrier de l’Avent CODA — jour 13](https://codadvent.fr/?day=13)

## Objectif

Embarquer le rover et sa page 404 dans une image Docker légère, puis démarrer le serveur Express dans un conteneur.

## Contenu de l’application

- `src/server.ts` expose une API HTTP avec Express.
- `src/rover.ts` contient la logique du rover.
- `src/public/` contient les fichiers de la page 404.
- `Dockerfile` décrit la construction de l’image.

L’API reçoit les commandes à l’adresse `POST /execute`, au format JSON :

```json
{
  "commands": "MMR"
}
```

## Image Docker

Le [Dockerfile](./Dockerfile) utilise deux étapes :

1. Une étape de construction qui installe les dépendances et compile le TypeScript.
2. Une image finale `node:20-alpine` qui contient les dépendances de production et les fichiers compilés.

Cette séparation évite d’inclure les outils de développement dans l’image finale.

## Installer, tester et compiler

Depuis le dossier `day-13-src` :

```bash
npm ci
npm test
npm run build
```

## Construire et lancer le conteneur

Toujours depuis `day-13-src` :

```bash
docker build -t wall-u .
docker run --rm -p 3001:3000 wall-u
```

Pour envoyer une commande au rover, dans un autre terminal :

```bash
curl -X POST http://localhost:3001/execute \
  -H "Content-Type: application/json" \
  -d '{"commands":"MMR"}'
```

Le serveur répond avec l’état du rover. La page 404 est servie pour les routes inconnues ou les requêtes invalides.

Pour arrêter le conteneur, utilise `Ctrl+C` dans le terminal où il tourne.
