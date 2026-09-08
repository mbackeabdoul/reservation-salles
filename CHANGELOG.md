Toutes les modifications de cette projet sont documentées ici.

## version 0
### On a ajouté
- Initialisation du dépôt Git.
- Création de la branche `main`.
- Fichiers de base : `.gitignore`, `README.md`, `CHANGELOG.md`.


## version 1
### on a ajouté
- Initialisation du projet Composer.
- Configuration de l'autoloading PSR-4.
- Installation des dépendances (FastRoute, Eloquent, PHP-DI, Respect/Validation, phpdotenv).


## version 2
### ona ajouté
- Dockerisation complète du projet (MySQL, PHP-FPM, Nginx) via `docker-compose.yml`.
- Dockerfile personnalisé pour PHP avec extensions `pdo_mysql`, `mbstring`, `zip`, `intl`.
- Configuration Nginx pour router les requêtes PHP vers PHP-FPM.
- Publication de l'image PHP sur Docker Hub (`mbackeabdoul/reservation-salles-php`).
### y avai une correction 
- Ajout des librairies système manquantes (`libonig-dev`) pour la compilation de l'extension `mbstring`.

## version 3
### on a ajouté
- Configuration de la connexion Eloquent via `Capsule\Manager` (`config/database.php`).
- Système de migrations avec `up`/`down` (`Src/Database/MigrationRunner.php`).
- Migration de la table `salles`.
- Migration de la table `reservations` avec clé étrangère vers `salles`.
- Commande CLI personnalisée `bin/console khoudoss::migrate` et `khoudoss::rollback`.
- Fichier `.env` avec les variables de connexion à la base.


## version 4
### on a Ajouté
- Modèle Eloquent `Salle` avec cast des types (`capacite` en entier, `active` en booléen).
- Modèle Eloquent `Reservation` avec cast des dates (`date_debut`, `date_fin` en objets datetime).
- Relation `hasMany` entre `Salle` et `Reservation`.
- Relation `belongsTo` entre `Reservation` et `Salle`.