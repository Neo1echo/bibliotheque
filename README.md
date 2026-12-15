# Bibliothèque universitaire : gestion des emprunts (projet 3IIR-G9)

Application web Laravel 11 qui réalise le cahier des charges du groupe 3IIR-G9 : catalogue, adhérents, prêts au guichet,
réservations avec file d’attente, restitutions, sanctions graduées, notifications, tableau de bord, rapports CSV et journal d’activité.

## 1. Prérequis

| Outil | Version |
|---|---|
| PHP | 8.2 ou plus, extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` |
| Composer | 2.x |
| MySQL | 8.0.16 ou plus (XAMPP, Laragon ou serveur MySQL) |
| Node.js | facultatif : seulement pour recopier Bootstrap et Chart.js (déjà fournis dans `public/vendor`) |

## 2. Installation (Windows avec XAMPP ou Laragon, ou Linux)

```bash
# 1. Dépendances PHP
composer install

# 2. Configuration : copier le modèle et générer la clé
cp .env.example .env            # sous Windows : copy .env.example .env
php artisan key:generate

# 3. Créer la base (phpMyAdmin ou ligne de commande)
#    CREATE DATABASE bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
#    puis renseigner DB_USERNAME et DB_PASSWORD dans .env

# 4. Tables, contraintes, déclencheurs et jeu de démonstration
php artisan migrate --seed
php artisan bibliotheque:detecter-retards     # crée les sanctions des retards du jeu de démonstration

# 5. Lancer l'application
php artisan serve                              # http://127.0.0.1:8000
```

Sous MySQL, la migration `2026_11_20_000013_ajouter_contraintes_mysql` crée les contraintes CHECK, les déclencheurs
(e-mail unique entre `users` et `adherents`, journal en écriture seule) et la vue `v_adherents_exclus` du MPD.
Si MySQL refuse la création des déclencheurs (binlog actif), exécutez une fois : `SET GLOBAL log_bin_trust_function_creators = 1;`.

## 3. Comptes de démonstration

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | admin@biblio.ma | Admin2026 |
| Bibliothécaire | biblio@biblio.ma | Biblio2026 |
| Adhérent | etudiant@biblio.ma | Etudiant2026 |
| Adhérent avec mot de passe provisoire (SEC-07) | nouveau@biblio.ma | Provisoire1 |

Changez ces mots de passe avant toute utilisation réelle.

## 4. Tâches planifiées (acteur « Planificateur »)

| Commande | Fréquence | Rôle |
|---|---|---|
| `php artisan bibliotheque:detecter-retards` | chaque jour à 00:30 | Avertissements (RM9), exclusions (RM10), fins d’exclusion (F-SAN-06) |
| `php artisan bibliotheque:expirer-reservations` | chaque heure | Expiration des réservations non retirées (RM8, F-RES-03) |
| `php artisan bibliotheque:sauvegarder` | chaque jour à 02:00 | Sauvegarde de la base dans `storage/app/sauvegardes` (SEC-23) |

Pour les déclencher automatiquement : `php artisan schedule:work` pendant la démonstration, ou une tâche cron
`* * * * * php /chemin/artisan schedule:run` (Planificateur de tâches sous Windows). Les tâches sont protégées
contre les exécutions en double (`withoutOverlapping`).

## 5. Tests

```bash
php artisan test                                           # SQLite en mémoire, aucune configuration
DB_CONNECTION=mysql DB_DATABASE=bibliotheque_test php artisan test   # même suite sur MySQL (créer la base avant)
```

75 tests, 524 assertions : cas TC-01 à TC-27, règles RM1 à RM17, scénarios T1 à T18, exigences de sécurité et calculs unitaires.
Les résultats détaillés sont dans `docs/resultats_tests.md`.

## 6. Organisation du code (section 10.3 du cahier des charges)

| Dossier | Contenu |
|---|---|
| `app/Models` | User, Adherent, Categorie, Auteur, Livre, Exemplaire, Emprunt, Reservation, Sanction, Parametre, Notification, JournalActivite |
| `app/Services` | EmpruntService, ReservationService, SanctionService, ParametreService, NotificationService, JournalService : toutes les règles RM1 à RM17 |
| `app/Http/Controllers` | Un contrôleur par module ; aucune règle métier dans les contrôleurs |
| `app/Http/Middleware` | VerifierRole (SEC-10), VerifierCompteActif (SEC-06, SEC-08), ChangementMotDePasseObligatoire (SEC-07), VerifierCsrf (SEC-18) |
| `app/Http/Requests` | Une classe FormRequest par formulaire (SEC-13) |
| `app/Policies` | EmpruntPolicy, ReservationPolicy, SanctionPolicy, AdherentPolicy, NotificationPolicy (SEC-11) |
| `app/Console/Commands` | Tâches planifiées |
| `config/auth.php` | Gardes `personnel` et `adherent` (SEC-01) |
| `database/migrations`, `database/seeders` | Schéma (aligné sur le MPD de la phase 2) et jeu de démonstration |
| `resources/views` | Pages Blade (Bootstrap 5, responsive) |
| `public/js` | Validation des formulaires, recherche instantanée, notifications (fetch, `textContent`) |
| `tests` | Plan de tests exécutable |

## 7. Sécurité en production

- `APP_DEBUG=false` (pages d’erreur 403, 404, 419, 429 et 500 sans détail technique, SEC-19).
- Le fichier `.env` n’est jamais versionné (SEC-22) ; `.env.example` ne contient aucun secret.
- Les mots de passe ne sont jamais stockés en clair ni journalisés (SEC-02, SEC-21).
