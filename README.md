# CampusRoom — Gestion des réservations de salles

Application web PHP de réservation de salles respectant des règles métier strictes et structurée selon une **architecture en couches** (Controller, DTO, Validation, Service, Repository, Model), conteneurisée avec **Docker**.

## Fonctionnalités

- **Réservation de salles encadrée** : vérification de la date (créneau à venir), de la durée maximale et des disponibilités.
- **Validation stricte des entrées** : validation dédiée avec `respect/validation` et objets de transfert (`Src/DTO`).
- **Architecture en couches & injection de dépendances** : séparation claire entre routage (`nikic/fast-route`), conteneur DI (`php-di/php-di`), services métier (`Src/Service`), dépôts (`Src/Repository`) et ORM Eloquent (`illuminate/database`).
- **Environnement Docker prêt à l'emploi** : services `nginx`, `php` et `mysql:8.0`.

## Structure du projet

```text
Src/
├── Application.php     # Point d'entrée et conteneur applicatif
├── Controller/         # Contrôleurs HTTP
├── DTO/                # Objets de transfert de données
├── Database/           # Connexion et configuration Eloquent
├── Exception/          # Gestion centralisée des erreurs métier
├── Model/              # Modèles Eloquent
├── Repository/         # Accès aux données
├── Service/            # Logique métier et règles de réservation
├── Validation/         # Règles de validation des requêtes
└── View/               # Vues serveur
```

## Stack technique

- **Langage & bibliothèques** : PHP 8, Eloquent (`illuminate/database`), FastRoute, PHP-DI, Respect\Validation, Dotenv
- **Base de données** : MySQL 8.0
- **Infrastructure** : Docker & Docker Compose (Nginx + PHP-FPM + MySQL)

## Démarrage local avec Docker

```bash
# 1. Cloner le dépôt
git clone https://github.com/mbackeabdoul/reservation-salles.git
cd reservation-salles

# 2. Copier la configuration d'environnement
cp env.exemples .env

# 3. Démarrer les conteneurs (Nginx, PHP, MySQL)
docker compose up -d --build

# 4. Installer les dépendances Composer dans le conteneur PHP
docker compose exec php composer install
```

## Auteur

**Abdoul Khoudoss Mbacké** — [Portfolio](https://abdoulkhoudoss.netlify.app) · [LinkedIn](https://www.linkedin.com/in/abdou-khoudoss-mbacke-bb7746185/)
