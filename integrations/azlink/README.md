# Intégration DarkRP pour AzLink 1.0.1

Ce correctif concerne le serveur Garry’s Mod. La fusion dans le dépôt web ne modifie pas le serveur de jeu.

À chaque envoi, AzLink ajoute dans `worlds` le nom de la carte, le temps écoulé depuis le lancement de la session en secondes et les effectifs par catégorie DarkRP. Les catégories « Police nationale » et « RAID » sont regroupées. « Sapeurs-pompiers » et « Transports » ont chacune leur compteur. Ces nombres indiquent le métier sélectionné, sans vérification de prise de service.

## Installation

1. Vérifier si `addons/azlink/lua/azlink/azlink.lua` contient déjà `baseData.worlds.entities` et les compteurs `city`. Dans ce cas, passer à l’étape 4.
2. Sauvegarder le fichier Lua et copier `paris-en-direct.patch` dans le dossier `garrysmod` qui contient `addons`.
3. Depuis ce dossier, vérifier puis appliquer le correctif si la vérification réussit.

   ```sh
   git apply --check paris-en-direct.patch
   git apply paris-en-direct.patch
   ```

4. Redémarrer le serveur de jeu lors de la prochaine maintenance. Après une mise à jour d’AzLink, vérifier que les ajouts sont toujours présents. L’ancien encart « Paris en direct » a été retiré de l’accueil Aurora.

Pour revenir en arrière, restaurer le fichier sauvegardé puis redémarrer le serveur de jeu.

## Joueurs enregistrés

Sur AzLink 1.0.1 avec le correctif ci-dessus, vérifier si le fichier contient déjà `registered_players`. Sinon, sauvegarder le fichier Lua, copier `joueurs-enregistres.patch` dans le dossier `garrysmod` et y exécuter les commandes suivantes.

```sh
git apply --check joueurs-enregistres.patch
git apply joueurs-enregistres.patch
```

Redémarrer le serveur de jeu en maintenance puis vérifier la carte après les prochains envois AzLink. Aucune migration web supplémentaire. Pour annuler, restaurer le fichier sauvegardé et redémarrer.

Le compteur interroge au maximum toutes les cinq minutes la clé primaire `uid` de `darkrp_player` via MySQLite. Il ne retient que les SteamID64 individuels et exclut les anciennes lignes UniqueID. Seul le total est ajouté aux données envoyées. Il dépend des comptes conservés dans la base active, y compris après une éventuelle réinitialisation. Si ce total manque, la carte affiche le pic de fréquentation sur 24 h.
