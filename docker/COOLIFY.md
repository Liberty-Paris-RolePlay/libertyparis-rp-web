# Déployer Liberty Paris RP sur Coolify

## Créer l’application

Dans https://coolify.alexandre-lb.fr, créer une application depuis le dépôt
`Liberty-Paris-RolePlay/libertyparis-rp-web` et choisir la branche qui contient la
migration. Appliquer les paramètres suivants.

| Paramètre Coolify | Valeur |
| --- | --- |
| Build Pack | Dockerfile |
| Base Directory | `/` |
| Dockerfile Location | `/Dockerfile` |
| Ports Exposes | `80` |
| Domains | URL publique HTTPS du site |
| Persistent Storage | Volume avec destination `/var/www/azuriom/storage/app` |

L’adresse du tableau de bord Coolify et le domaine public du site sont configurés
séparément. Le DNS du domaine public doit pointer vers le serveur du proxy.
Le proxy communique avec Apache sur le port interne 80, sans publication de port
sur l’hôte.

[Documentation Dockerfile](https://coolify.io/docs/applications/builds/dockerfile)
· [Stockage persistant](https://coolify.io/docs/applications/configuration/persistent-storage)

## Restaurer le site existant

1. Exporter la base MySQL/MariaDB du site d’origine et restaurer le dump sur une
   base accessible depuis le conteneur. Utiliser le nom réseau du service comme
   `DB_HOST` si la base tourne dans Coolify.
2. Dans **Environment Variables**, reporter les valeurs utiles de `html/.env`
   comme variables d’exécution. Conserver la valeur exacte de `APP_KEY`, les
   paramètres Steam/SMTP et les éventuelles clés d’intégration utilisées. Mettre
   `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` à l’URL publique HTTPS,
   `APP_LOCALE=fr`, `AZURIOM_GAME=gmod` et `SESSION_SECURE_COOKIE=true`. Puis renseigner `DB_CONNECTION=mysql`,
   `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD`.
3. Déployer l’image et transférer le contenu de `html/storage/app/public` dans
   `/var/www/azuriom/storage/app/public`. Les médias sont aussi disponibles dans
   le dossier local `libertyparis-rp-web/storage/app/public`. Depuis le serveur
   Docker, une fois le dossier source transféré sur le serveur, utiliser :

   ```sh
   docker cp /chemin/vers/medias/. <conteneur>:/var/www/azuriom/storage/app/public/
   docker exec <conteneur> chown -R www-data:www-data /var/www/azuriom/storage/app/public
   ```

4. Sur une copie de la base restaurée, vérifier les migrations avec
   `runuser -u www-data -- php /var/www/azuriom/artisan migrate:status`.
   Appliquer les migrations en attente avec
   `runuser -u www-data -- php /var/www/azuriom/artisan migrate --force` après
   sauvegarde et validation. L’image ne lance pas de migration au démarrage.
5. Dans **Scheduled Tasks**, ajouter la commande suivante avec la fréquence
   `* * * * *` pour faire tourner le planificateur Azuriom.

   ```sh
   runuser -u www-data -- php /var/www/azuriom/artisan schedule:run
   ```

Vérifier la page d’accueil, la connexion Steam, les pages des plugins actifs et
l’affichage des médias avant de basculer le trafic. Le code des plugins et des
thèmes est livré dans l’image. Pour conserver une modification de leur code ou
de la liste `plugins/plugins.json` entre deux déploiements, la reporter dans Git.

[Documentation des tâches planifiées](https://coolify.io/docs/applications/operations/scheduled-tasks)

La migration couvre le site Azuriom de `html`. Les applications voisines
`boutique`, `fastdl` et `loadingscreen` ont leur propre déploiement.

## Mettre Azuriom à jour

L’image Docker désactive l’installation du cœur depuis le panneau Azuriom. Pour
mettre le cœur à jour, intégrer la version dans le dépôt, vérifier l’image puis
redéployer la branche de production dans Coolify. Les personnalisations et les
médias restent gérés respectivement dans Git et dans le volume persistant.

Sur une base existante, vérifier les migrations après le déploiement. La version
1.2.13 utilise la colonne nullable `roles.icon`. Si sa migration est en attente,
sauvegarder la base puis appliquer les migrations selon la procédure ci-dessus.
