# Guide du front end

Tout est écrit en HTML, CSS et JavaScript, sans bibliothèque.

- **HTML** : ce qu'il y a dans la page (`resources/views`)
- **CSS** : à quoi elle ressemble (`public/css`)
- **JavaScript** : ce qui se passe quand on clique ou quand on écrit (`public/js`)

## 1. Le CSS, dans l'ordre

| Fichier | Contenu | À savoir expliquer |
|---|---|---|
| `style.css` | Couleurs, polices, textes | Les variables : `--vert` et `var(--vert)` |
| `menu.css` | Menu et place du contenu | `display: grid`, `position: sticky`, `@media` |
| `composants.css` | Boutons, formulaires, tableaux, messages | `display: flex`, `:hover`, une classe réutilisée partout |
| `pages.css` | Connexion, accueil, rayon de livres | `writing-mode`, `:nth-child`, `transform` |

## 2. Le JavaScript, du plus simple au plus long

| Fichier | Ce qu'il fait | À savoir expliquer |
|---|---|---|
| `messages.js` | Bouton pour fermer un message | `querySelectorAll`, `forEach`, `addEventListener` |
| `menu.js` | Ouvrir le menu sur téléphone | `classList.toggle` |
| `rayon.js` | Fiche d'un livre, choix rayon ou liste | `showModal`, `localStorage` |
| `confirmation.js` | Demander avant de supprimer | `preventDefault`, `submit` |
| `recherche.js` | Filtrer pendant que l'on écrit | l'événement `input`, `includes`, `dataset` |
| `formulaire.js` | Erreur sous chaque champ | `checkValidity`, `validity` |
| `tableau.js` | Trier une colonne | `sort`, `localeCompare` |

Tous suivent le même chemin : **trouver** un élément, **écouter** un événement, **changer** la page.

## 3. Les pages

- `layouts/app.blade.php` : la structure commune. Elle charge le CSS et le JavaScript.
- `partials/menu.blade.php` et `menu-adherent.blade.php` : les deux menus.
- `partials/rayon.blade.php` : le rayon, utilisé par le personnel et par l'adhérent.
- `partials/statut.blade.php` : l'étiquette de couleur d'un statut.
- Les autres dossiers : une page par action (`index`, `create`, `edit`).

## 4. Questions possibles

**Pourquoi vérifier un formulaire en JavaScript et dans Laravel ?**
JavaScript répond tout de suite, sans recharger. Mais on peut le désactiver : seul Laravel protège les données.

**Comment le site s'adapte-t-il au téléphone ?**
`@media (max-width: 860px)` change la grille : le menu passe en haut et chaque ligne de tableau devient un bloc.

**Pourquoi un livre est-il en pointillés ?**
Blade écrit la classe `livre-sorti` quand `nbDisponibles()` vaut 0.

**Comment changer la couleur principale ?**
Une seule ligne : `--vert` au début de `style.css`.

## 5. Exercices

1. Changer `--jaune` et regarder ce qui change.
2. Changer la hauteur des livres dans `pages.css`.
3. Ajouter une nouvelle question dans un formulaire avec `data-confirmation`.
