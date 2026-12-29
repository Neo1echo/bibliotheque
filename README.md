# Bibliothèque : gestion des emprunts

## Installer

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Si `migrate` propose de créer la base, répondre `yes`. Ouvrir http://127.0.0.1:8000

## Comptes de test

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@biblio.ma | Admin2026 |
| Bibliothécaire | biblio@biblio.ma | Biblio2026 |
| Adhérent | youssef@biblio.ma | Etudiant2026 |
| Adhérent (mot de passe provisoire) | nora@biblio.ma | Provisoire1 |

## Tâches automatiques

| Commande | Rôle | Quand |
|---|---|---|
| `php artisan bibliotheque:retards` | Avertissements et exclusions | chaque jour |
| `php artisan bibliotheque:reservations` | Expirer les réservations non retirées | chaque heure |
| `php artisan bibliotheque:sauvegarder` | Copier la base | chaque jour |

Pour les lancer automatiquement : `php artisan schedule:work`

## Où se trouve quoi ?

- Les règles (RM1 à RM17) : `app/Models` (Emprunt, Reservation, Sanction, Adherent, Exemplaire)
- Les droits de chaque rôle : `app/Http/Middleware/VerifierRole.php` et `routes/web.php`
- Les tests : `tests/Feature/BibliothequeTest.php`, à lancer avec `php artisan test`
