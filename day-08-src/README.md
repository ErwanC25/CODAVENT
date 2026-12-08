
# Chapitre 8 — Les températures fracturées

Énoncé : [Calendrier de l’Avent CODA — jour 8](https://codadvent.fr/?day=8)

## Objectif

Cet exercice demande d’utiliser l’**Example Mapping** pour clarifier les règles qui relient une séquence de trois températures à un état supposé de la zone.

## Notre Example Mapping

- **Histoire** : le besoin à satisfaire.
- **Règle** : le comportement attendu.
- **Exemple** : un cas concret qui illustre la règle.
- **Question** : une information manquante ou une ambiguïté à résoudre.

### User Story 1 — Comprendre l’état DORMANT

**Histoire**
En tant que lutin analyste, je veux identifier quand une zone est dormante afin de savoir qu’elle ne représente pas de danger immédiat.

**Règle proposée**
Une séquence de trois températures identiques indique l’état `DORMANT`.

**Exemple**
`-12, -12, -12` → `DORMANT`

**Questions**

- Une séquence identique indique-t-elle toujours `DORMANT`, quelle que soit la température ?
- Comment la distinguer d’une zone stable et élevée (`STABLE`) ?

### User Story 2 — Détecter un réveil progressif

**Histoire**
En tant que lutin de surveillance, je veux reconnaître une hausse progressive afin d’anticiper une activité imminente.

**Règle proposée**
Une séquence strictement croissante avec une hausse modérée indique `RÉVEIL`.

**Exemple**
`-12, -8, -4` → `RÉVEIL`
Les augmentations sont de `+4`, puis `+4`.

**Questions**

- Quelle amplitude définit une hausse « modérée » ?
- Les deux augmentations doivent-elles être similaires ?

### User Story 3 — Identifier une ouverture imminente

**Histoire**
En tant que lutin de sécurité, je veux détecter une hausse rapide afin de savoir qu’une ouverture est possible.

**Règle proposée**
Une forte hausse dépassant un seuil critique indique `OUVERTURE`.

**Exemple**
`-4, 0, 6` → `OUVERTURE`
La hausse totale est de `+10`.

**Questions**

- Quelle valeur constitue le seuil critique ?
- Le seuil s’applique-t-il à la hausse totale ou à chaque variation entre deux mesures ?

### User Story 4 — Reconnaître une stabilité active

**Histoire**
En tant que responsable de l’atelier, je veux distinguer une zone stable froide d’une zone stable active.

**Règle proposée**
Une séquence constante à température élevée indique `STABLE`.

**Exemple**
`6, 6, 6` → `STABLE`

**Questions**

- À partir de quelle température considère-t-on une zone comme « élevée » ?
- Cette règle complète-t-elle celle de `DORMANT` ? Il faut préciser comment départager les deux états.

### User Story 5 — Alerter en cas de danger

**Histoire**
En tant que lutin en première ligne, je veux être alerté en cas d’inversion brutale afin de déclencher une procédure d’urgence.

**Règle proposée**
Une hausse suivie d’une forte chute indique `DANGER`.

**Exemple fourni**
`6, 0, -6` → `DANGER`

**Question**
L’exemple montre une chute, mais pas la hausse qui devrait la précéder selon la règle. Faut-il regarder une mesure ou une séquence précédente pour détecter cette inversion ?

## Questions générales à résoudre

- Que faire lorsqu’une séquence correspond à plusieurs règles ou à aucune ?
- Les seuils doivent-ils être décidés par les lutins responsables des règles métier ?
- Les mesures sont-elles toujours exactement au nombre de trois ?

## Bilan provisoire

Les exemples permettent de proposer des associations entre séquences et états, mais plusieurs seuils et cas limites restent à préciser. En Example Mapping, ces points sont notés comme des questions plutôt que résolus par des suppositions.
