# Chapitre 3 — Une histoire de sauvegarde

Énoncé : [Calendrier de l’Avent CODA](https://codadvent.fr/?day=3)

## Le défi

Le script de sauvegarde `backup.sh` existe déjà, mais il n’est pas lancé automatiquement. Il faut planifier son exécution quotidienne à **6 h UTC** et conserver ses sorties dans `backup.log`, sans modifier le script.

## Ma solution

J’ai configuré une tâche cron dans `copy_fichier_crontab` :

```cron
CRON_TZ=UTC
0 6 * * * cd /home/erwan/Documents/codavent/day-03-src && /home/erwan/Documents/codavent/day-03-src/backup.sh >> /home/erwan/Documents/codavent/day-03-src/backup.log 2>&1
```

- `CRON_TZ=UTC` fixe le fuseau horaire de la planification.
- `0 6 * * *` signifie tous les jours à 6 h.
- `cd` place cron dans le dossier du projet avant de lancer le script.
- `>> backup.log 2>&1` ajoute les sorties standard et les erreurs au fichier de log.

Les chemins absolus correspondent à ma machine : il faut les adapter si le dépôt est déplacé ou installé sur un autre serveur.

## Installer la tâche

Depuis `day-03-src`, on peut installer cette configuration pour l’utilisateur courant avec :

```bash
crontab copy_fichier_crontab
```

Le script `backup.sh` reste inchangé ; c’est cron qui se charge de le lancer automatiquement.
