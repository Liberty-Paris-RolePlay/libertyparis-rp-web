# IndexNow pour libertyparis-rp.fr

La tâche PHP s’exécute hors du parcours des visiteurs. Elle compare le sitemap public et les pages canoniques avec le dernier état accepté. Elle envoie les ajouts, changements et suppressions par lots de 1 000 URL maximum. Les pages hors domaine et privées sont exclues. Une page retirée du sitemap qui avait été signalée peut faire l’objet d’une dernière notification de suppression.

Une date lastmod permet de sauter la lecture des articles inchangés. La tâche vérifie jusqu’à 100 contenus datés modifiés par passage. Pour les pages sans date, elle compare les titres, descriptions et textes des guides.

## Mise en service volontaire

1. Vérifier le sitemap https://libertyparis-rp.fr/sitemap.xml et conserver un volume persistant pour `/var/www/azuriom/storage/app`. Le fichier `indexnow.json` contient les URL publiques et leurs dates ou empreintes. Ne pas monter un volume vide sur des données existantes.
2. Générer une clé publique distincte pour ce domaine avec `openssl rand -hex 16`. La définir dans Coolify sous `INDEXNOW_KEY` à l’exécution uniquement. Ne jamais réutiliser un secret de l’application.
3. Après redémarrage du conteneur, vérifier que https://libertyparis-rp.fr/indexnow-key.txt renvoie uniquement cette valeur en texte brut sans redirection.
4. Planifier dans le conteneur `php /var/www/azuriom/docker/indexnow.php` chaque heure, sur une seule instance. La première exécution soumet les URL publiques admissibles. Une réponse HTTP 200 ou 202 valide l’envoi, sans garantie d’indexation. Sur erreur, conserver le fichier et contrôler les journaux avant le passage suivant.
5. Pour désactiver, suspendre la tâche, retirer la variable et redémarrer. Le fichier public est alors supprimé. Aucune migration.

Test local sans réseau avec `php docker/test-indexnow.php`. [Protocole IndexNow](https://www.indexnow.org/documentation).

## Vérifications séparées après déploiement

Contrôler la redirection de /shop et les URL canoniques. Faire rediriger www vers le domaine principal seulement après configuration DNS et certificat. Au niveau du proxy, éviter de servir le site sur une requête adressée directement à l’IP. Conserver les enregistrements TXT de vérification des moteurs.

Pour retrouver les anciens liens avec un compte en lecture seule et en adaptant les préfixes des tables, exécuter séparément les requêtes applicables. Vérifier chaque destination avant toute correction éditoriale.

```sql
SELECT id FROM pages WHERE content LIKE '%paris75-rp.fr%';
SELECT id FROM posts WHERE content LIKE '%paris75-rp.fr%';
SELECT id FROM wiki_pages WHERE content LIKE '%paris75-rp.fr%';
SELECT id, discussion_id FROM forum_posts WHERE content LIKE '%paris75-rp.fr%';
```
