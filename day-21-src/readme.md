
# Jour 21 — Cracker un mot de passe en JavaScript

<br>

## Objectif

<br>

Retrouver le mot de passe d'un portail en analysant du code JavaScript minifié et en comprenant son système de validation.

## Fonctionnement

<br>

- Le code JavaScript contient une fonction `validate()` qui vérifie le mot de passe.
- Le mot de passe doit contenir exactement 6 caractères.
- Seuls les caractères `acelmnov1234567890` sont autorisés.
- Le mot de passe est comparé à une empreinte SHA-256.
- Une méthode de force brute permet de tester différentes combinaisons jusqu'à trouver la bonne.

## Solution

<br>

Le mot de passe trouvé est `vecna1`.

Son empreinte SHA-256 correspond à celle enregistrée dans le code JavaScript.

## Lancer le projet

<br>

Ouvrir le fichier `index.html` dans un navigateur ou utiliser Live Server avec VS Code.

Entrer le mot de passe `vecna1` puis cliquer sur **TRAVERSER** pour obtenir le message « Accès autorisé ».
