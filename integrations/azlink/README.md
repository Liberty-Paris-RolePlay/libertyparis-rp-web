# Paris en direct pour AzLink 1.0.1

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

4. Redémarrer le serveur de jeu lors de la prochaine maintenance. Après le prochain envoi AzLink, vérifier les effectifs, la carte et la durée sur la page d’accueil Aurora avec la [PR web #10](https://github.com/Liberty-Paris-RolePlay/libertyparis-rp-web/pull/10) déployée.

Le bloc reste masqué si les catégories DarkRP ne sont pas disponibles. La carte et l’historique de fréquentation du site fonctionnent sans cette extension. Après une mise à jour d’AzLink, vérifier que les ajouts sont toujours présents.

Pour revenir en arrière, restaurer le fichier sauvegardé puis redémarrer le serveur de jeu.
