# CarRent — Plateforme de location de voitures

Application web complète de location de véhicules développée avec **Laravel 13 (MVC)**, **MySQL 8**, **Blade**, **Bootstrap 5** et **Chart.js**.
Elle comprend un site public, un espace client sécurisé et un tableau de bord d'administration complet.

> **Marché : Tunisie** — prix en **dinar tunisien (TND)**, fuseau `Africa/Tunis`, villes et agences tunisiennes, paiement préparé pour Konnect / Paymee / ClicToPay.

> Slogan : « Votre liberté commence au volant. »

---

## 1. Fonctionnalités

### Site public

- Page d'accueil : bannière, barre de recherche (dates + lieu), véhicules populaires, catégories, avantages, processus de réservation, témoignages, footer.
- Catalogue avec filtres (recherche, catégorie, marque, prix min/max, carburant, transmission, places, disponibilité) et **recherche dynamique AJAX** (sans rechargement).
- Fiche véhicule : galerie d'images, caractéristiques techniques, conditions de location, avis clients, widgets de réservation avec **calcul du prix en temps réel**.

### Espace client

- Inscription, connexion, mot de passe oublié/réinitialisation (Laravel Breeze).
- Réservation en ligne : dates, lieux de récupération/restitution, options, total calculé **côté serveur**.
- Mes réservations : filtres par statut, détail, annulation (gratuite jusqu'à 48 h avant le départ), téléchargement de la confirmation en **PDF**.
- Profil : modification des informations personnelles, changement de mot de passe, historique des locations, suppression de compte.

### Administration

- Dashboard : 8 indicateurs (flotte, véhicules loués, clients, réservations, revenus totaux/mensuels, en attente, taux d'occupation) et 4 graphiques Chart.js (revenus, réservations par mois, catégories, statuts).
- Gestion des véhicules (CRUD, image principale + galerie, prix, disponibilité).
- Gestion des réservations (recherche, filtres statut/dates, confirmation, refus, changement de statut, recalcul en cas de modification des dates).
- Gestion des clients (recherche, fiche, historique, modification, désactivation/réactivation).
- Gestion des paiements (montant, méthode, référence, statut, encaissement, remboursement).
- Gestion des catégories (création, édition, suppression protégée).

---

## 2. Stack technique

| Couche | Technologies |
|---|---|
| Backend | Laravel 13.40, PHP 8.3, architecture MVC, Eloquent ORM |
| Authentification | Laravel Breeze (Blade), hachage bcrypt, vérification d'état du compte |
| Base de données | MySQL 8.4 (migrations, seeders, factories, index, clés étrangères) |
| Frontend | Blade, Bootstrap 5.3, Bootstrap Icons, CSS3 personnalisé, JavaScript (Fetch API / AJAX) |
| Graphiques | Chart.js 4 |
| PDF | barryvdh/laravel-dompdf |
| Tests | PHPUnit 12 (tests unitaires + fonctionnels) |

Les assets Bootstrap, Bootstrap Icons et Chart.js sont **vendorisés** dans `public/vendor/` : aucun build npm n'est nécessaire.

### Paramètres de localisation

Tout le marché est centralisé dans `config/carrent.php` :

| Clé | Valeur |
|---|---|
| `country` | TN — Tunisie — indicatif `+216` |
| `currency` | TND — Dinar tunisien — 3 décimales (millimes) |
| `timezone` | `Africa/Tunis` |
| `locales` | `fr` (principal), `ar` (RTL préparé), `en` |
| `governorates` | les 24 gouvernorats tunisiens |
| `cities` | Tunis, Sfax, Sousse, Monastir, Hammamet, Djerba, Nabeul, Bizerte, Kairouan, Gabès… |
| `pickup_locations` | aéroports Tunis-Carthage, Djerba-Zarzis, Monastir, Sfax-Thyna, Enfidha, gares et centres-villes |
| `deposit` | caution de 1 500,000 TND |
| `payments.providers` | manual (actif), konnect / paymee / clictopay (prévus) |

Le helper `money()` et les graphiques Chart.js lisent cette configuration : changer de devise ne demande aucune modification des vues. Les layouts ajoutent `dir="rtl"` automatiquement lorsque la locale est `ar`.

---

## 3. Installation

### Prérequis

- PHP ≥ 8.3 avec les extensions `pdo_mysql`, `mbstring`, `openssl`, `gd`, `dom`, `zip`
- Composer 2
- MySQL 8 (ou MariaDB 10.6+)
- Node.js **non requis** (assets déjà compilés et vendorisés)

### Étapes

```bash
# 1. Dépendances PHP
composer install

# 2. Environnement
cp .env.example .env
php artisan key:generate
```

Configurez ensuite la base dans `.env` :

```dotenv
APP_NAME="CarRent"
APP_URL=http://localhost:8000
APP_LOCALE=fr
APP_TIMEZONE=Africa/Tunis

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=carrent
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 3. Base de données
mysql -u root -e "CREATE DATABASE carrent CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --seed

# 4. Lien symbolique pour les uploads
php artisan storage:link

# 5. Lancement
php artisan serve
```

L'application est disponible sur **http://localhost:8000**.

> Si le stockage des images uploadées ne fonctionne pas sous Windows, exécutez `php artisan storage:link` dans un terminal avec les droits nécessaires.

---

## 4. Comptes de démonstration

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@carrent.test` | `password` |
| Client | `sophie@carrent.test` | `password` |
| Client | `karim@carrent.test` | `password` |
| Client | `lea@carrent.test` | `password` |

Les seeders créent 6 catégories, **22 véhicules**, 6 clients tunisiens, 23 réservations (tous statuts) réparties entre Tunis, Sfax, Sousse et Djerba, paiements en TND et avis.

---

## 5. Architecture

```
app/
├── Enums/                     BookingStatus, PaymentStatus, CarStatus, UserRole, UserStatus
├── Exceptions/                BookingConflictException
├── Http/
│   ├── Controllers/
│   │   ├── Auth/              Contrôleurs Breeze (login, register, reset…)
│   │   ├── Admin/             Dashboard, Car, Booking, User, Payment, Category
│   │   ├── HomeController     Page d'accueil
│   │   ├── CarController      Catalogue + fiche véhicule (AJAX)
│   │   ├── BookingController  Réservation, annulation, confirmation PDF
│   │   ├── ProfileController  Espace client
│   │   └── ReviewController   Dépôt d'avis
│   ├── Middleware/            EnsureUserIsAdmin, EnsureAccountIsActive
│   └── Requests/              Validation (Booking, Car, Category, Payment, Review, Profile…)
├── Models/                    User, Car, Category, CarImage, Booking, Payment, Review
├── Policies/                  BookingPolicy, CarPolicy, PaymentPolicy, ReviewPolicy
├── Services/
│   ├── BookingService         Prix, conflits, transactions, transitions de statut
│   ├── PaymentService         Enregistrement / encaissement / remboursement
│   ├── StatisticsService      KPI et séries pour Chart.js
│   └── Payments/              PaymentGateway + ManualGateway (Konnect / Paymee / ClicToPay prévus)
├── Support/helpers.php        money(), media_url(), french_date(), initials()
└── Providers/                 Politiques, pagination Bootstrap, binding du gateway

database/
├── migrations/                users, categories, cars, car_images, bookings, payments, reviews
├── factories/                 User, Category, Car, Booking, Payment, Review
└── seeders/                   Category, User, Car, Booking

resources/views/
├── layouts/                   app, admin, guest
├── partials/                  car-card, flash, star-rating
├── home, cars/, bookings/, profile/, auth/
└── admin/                     dashboard, cars, bookings, users, payments, categories

public/
├── css/carrent.css            Design system complet
├── js/carrent.js              Filtres AJAX, calcul de prix, galerie, alertes
├── js/admin.js                Graphiques Chart.js
├── images/                    Logo, placeholder, photos de véhicules
└── vendor/                    Bootstrap 5, Bootstrap Icons, Chart.js

routes/
├── web.php                    Routes publiques / client / admin
└── auth.php                   Routes d'authentification Breeze
```

### Séparation des routes

- **Publiques** : `/`, `/nos-voitures`, `/nos-voitures/{car}`
- **Client** (`auth` + `active`) : `/dashboard`, `/reservations/*`, `/mes-reservations/*`, `/mon-profil`
- **Administrateur** (`auth` + `admin`) : `/admin/*`

---

## 6. Modèle de données

| Table | Champs principaux |
|---|---|
| `users` | name, email (unique), password, phone, address, country_code (TN), governorate, city, postal_code, role, status |
| `categories` | name (unique), slug (unique), description |
| `cars` | brand, model, year, category_id → categories, description, price_per_day (DECIMAL 12,3), currency (TND), transmission, fuel_type, seats, doors, registration_number (unique), status, main_image |
| `car_images` | car_id → cars, image_path, sort_order |
| `bookings` | user_id → users, car_id → cars, start_date, end_date, pickup_location, return_location, number_of_days, price_per_day, options_price, total_price (DECIMAL 12,3), currency (TND), status, notes, cancelled_at |
| `payments` | booking_id → bookings, amount (DECIMAL 12,3), currency (TND), payment_method, gateway, transaction_reference (unique), status, paid_at |
| `reviews` | user_id → users, car_id → cars, booking_id → bookings (unique), rating (1–5), comment |

Index ajoutés : `(status, category_id)` sur `cars`, `(car_id, start_date, end_date)` et `(user_id, status)` sur `bookings`, `(status, paid_at)` sur `payments`, `(car_id, rating)` sur `reviews`.

---

## 7. Règles métier

### Calcul du prix

```
nombre_de_jours  = date_fin - date_début + 1   (les deux jours sont comptés)
prix_base        = nombre_de_jours × prix_journalier (TND)
options          = assurance (25 TND/jour) + siège enfant (15 TND) + conducteur additionnel (30 TND)
total            = prix_base + options
caution          = 1 500,000 TND (empreinte bancaire)
```

Tous les montants sont stockés en `DECIMAL(12,3)` et affichés avec trois décimales (millimes), par exemple `1 250,000 TND`.

Le prix n'est **jamais** repris du formulaire : `BookingService::calculatePrice()` recalcule tout à partir du prix en base.

### Anti-double réservation

`BookingService::create()` exécute une transaction MySQL et verrouille la ligne du véhicule (`lockForUpdate`) avant de vérifier les chevauchements sur les statuts bloquants (`pending`, `confirmed`, `ongoing`). Une période déjà réservée lève `BookingConflictException`.

Deux locations consécutives (fin = veille du début suivant) sont autorisées.

### Statuts

```
pending → confirmed → ongoing → completed
   ↘ cancelled
```

Les transitions sont contrôlées côté serveur (`BookingService::allowedTransitions`).

### Annulation client

Possible uniquement pour `pending`/`confirmed` et au plus tard **2 jours avant** la date de début (`Booking::isCancellable()`), et uniquement par le propriétaire (`BookingPolicy`).

---

## 8. Sécurité

- Mots de passe hachés (bcrypt), règles de robustesse Laravel.
- Protection CSRF sur tous les formulaires, échappement Blade systématique.
- Requêtes Eloquent paramétrées (aucune concaténation SQL).
- Middlewares `auth`, `admin`, `active` + `Policies` pour la propriété des réservations.
- Comptes désactivés : déconnexion forcée au login et sur chaque requête.
- Validation serveur complète via Form Requests ; les fichiers uploadés sont limités en type et en taille (4 Mo, JPG/PNG/WebP).
- Transactions et verrous MySQL lors de la création de réservation.
- Limitation du nombre de tentatives de connexion (Breeze / RateLimiter).
- Seul un administrateur peut gérer véhicules, clients, paiements et catégories.
- Un véhicule avec réservations actives ne peut pas être supprimé.

> **Production** : `APP_DEBUG=false`, HTTPS obligatoire, sauvegardes MySQL, `php artisan config:cache route:cache view:cache`.

---

## 9. Paiements — architecture extensible

`App\Services\Payments\PaymentGateway` définit le contrat (`method()`, `charge()`).
`ManualGateway` gère les règlements hors ligne (espèces, virement, carte à l'agence).

Les prestataires tunisiens sont **déclarés mais désactivés** dans `config/carrent.php` (`payments.providers`) :
Konnect, Paymee et ClicToPay. Aucune intégration factice n'est simulée : les clés marchandes sont requises.

Pour brancher un prestataire :

1. Créez `KonnectGateway implements PaymentGateway` (montants envoyés en TND, format millimes).
2. Changez le binding dans `AppServiceProvider::register()`.
3. Renseignez la clé API dans `.env` (nom indiqué dans la configuration) et passez `enabled` à `true`.
4. Ajoutez la méthode correspondante dans `Payment::METHODS` et la colonne `gateway` du paiement.

Les contrôleurs et vues n'ont pas à être modifiés. Statuts gérés : `pending`, `paid`, `failed`, `refunded`.

---

## 10. Tests

```bash
php artisan test
```

Couverture :

- **Unit** (`tests/Unit/BookingServiceTest.php`) : calcul des jours, prix, options, conflits, annulation.
- **Feature** (`tests/Feature`) :
  - `PublicSiteTest` : accueil, catalogue, filtres, recherche AJAX, fiche véhicule, inscription, connexion, rôles.
  - `BookingTest` : création, recalcul serveur, conflits, permissions, annulation, PDF, compte désactivé.
  - `AdminTest` : accès admin, CRUD véhicules, validation, suppression protégée, confirmation, paiements, désactivation client, catégories.
  - `ProfileTest` : mise à jour du profil, unicité e-mail, changement de mot de passe, suppression du compte.

Les tests utilisent SQLite en mémoire (`phpunit.xml`) pour être rapides et isolés ; l'application tourne sur MySQL.

Résultat attendu : **tous les tests passent**.

---

## 11. Design

- Palette : navy `#0b1220`, orange signature `#ef5b0c`, gris clairs `#f5f7fb`.
- Typographie système, hiérarchie visuelle forte, boutons avec micro-animations.
- Cartes véhicules avec effet de survol, badges de statut, tarif flottant.
- Dashboard avec sidebar fixe, cartes KPI et graphiques.
- Responsive : ordinateurs, tablettes et smartphones (sidebar escamotable, grilles adaptatives).
- Accessibilité : contrastes, focus visibles, `prefers-reduced-motion` respecté.

---

## 12. Commandes utiles

```bash
php artisan migrate:fresh --seed   # réinitialise la base avec les données de démo
php artisan optimize:clear         # vide caches config/routes/vues
php artisan test --filter=Booking  # tests ciblés
php artisan serve                  # serveur de développement
```

---

**CarRent** — projet Laravel complet, sécurisé, responsive et prêt à être déployé en production.
# CarRent
