# SSTemp

Le type `tchoblond59/sstemp:temperature` fournit le widget `thermometer`. [TemperatureSensor](src/TemperatureSensor.php) lit les deux dernières trames SET, type 0 pour les °C et type 1 pour l’humidité relative en %. Les mesures restent indépendantes. La date affichée est celle de la température.

La roue dentée ouvre les moyennes horaires de la semaine, le seuil et les destinataires. Configurer le transport de courriel de Laravel avant utilisation. Une température supérieure ou égale au seuil, y compris un seuil de 0 °C, déclenche l’alerte avec un intervalle minimal de 30 minutes. Une trame d’humidité seule ne déclenche aucun envoi. Le chemin historique `/widget/SSTemp/{sensorId}` reste disponible. La route native `/widgets/temperature/{id}` reçoit le numéro du widget.

## Installation et compatibilité

Utiliser LaraHome avec le registre natif, Laravel 13 et [larahome/contracts ^0.4](https://github.com/tchoblond59/LaraHome-Contracts/tree/v0.4.0). Une fois le paquet installé par Composer, appliquer les migrations puis lancer `php artisan larahome:plugins:discover`. Activer le plugin dans **Plugins** et ajouter le capteur au tableau. Le registre utilise le type stable stocké dans `sensors.device_type`.

Le widget lit `sensor_states` et ne propose aucune commande. Les statistiques utilisent `messages`. Les événements PHP restent internes. Les tableaux sont rafraîchis via les canaux privés de LaraHome.

## Tests

Depuis le dépôt du plugin, exécuter `bash tools/test` après installation des dépendances de LaraHome et construction de son image Docker PHP 8.5. Le script utilise SQLite en mémoire et recherche LaraHome dans le dossier voisin. La variable `LARAHOME_PATH` permet de préciser un autre emplacement.


## Version 2.0

Installer depuis le verrou Composer de [LaraHome](https://github.com/tchoblond59/LaraHome) avec Laravel 13 et `larahome/contracts ^0.4`. Sauvegarder la base avant la migration. Pour tester ce dépôt, définir `LARAHOME_PATH` vers la racine de l’hôte installé et lancer `php "$LARAHOME_PATH/vendor/bin/phpunit" -c phpunit.xml` avec PHP 8.5. Le bootstrap donne priorité aux classes de ce dépôt.

## Interface Vue 3 et Inertia

Le [point d’entrée](resources/js/index.ts) exporte le [widget](resources/js/Widgets/) et la [page de réglages](resources/js/Pages/Settings.vue). Le contrôleur demande `tchoblond59/sstemp::Settings`. L’hôte fournit Vue, Inertia, le SDK et la connexion temps réel.

Après installation ou mise à jour dans LaraHome, lancer `npm ci` et `npm run build` à la racine de l’hôte. Vérifier la page et les commandes en aperçu avant d’activer le matériel. Voir le [guide des plugins](https://github.com/tchoblond59/LaraHome/blob/master/docs/plugins.md) pour le développement local et les tests.

## Descriptions dans Messages

Le contrat facultatif `ProvidesMessageDescriptions` interprète les trames SET du capteur associé pour les données suivantes — température (0) et humidité (1). Les valeurs brutes restent disponibles dans l’historique et en direct. La description ne déclenche aucune action.
Pour un autre capteur, la description reste générique et cède la priorité aux décodeurs spécialisés.
