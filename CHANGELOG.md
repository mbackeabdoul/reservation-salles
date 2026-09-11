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

## veersion4
### Ajouté
- Script de seed (`database/seed.php`) insérant 5 salles initiales.
- Commande CLI `bin/console khoudoss::seed`, idempotente via `firstOrCreate`.
- Dockerhub pour ls tags meme si k leeruma ndaxx mmongi dox

## version 5
### Ajouté
- Interface `ValidatorInterface` et classe `ValidationResult`.
- Pattern Adaptateur (`RuleInterface`, `RespectRuleAdapter`) 
- 
## version 6
### Ajouté
- `CreerSalleDTO` avec conversion de types via `fromArray()`.
- `CreerReservationDTO` avec conversion des dates en `DateTimeImmutable`.

## version 7
### Ajouté
- `SalleRepositoryInterface` et `EloquentSalleRepository`.
- `ReservationRepositoryInterface` et `EloquentReservationRepository`, avec détection de conflit de créneaux.