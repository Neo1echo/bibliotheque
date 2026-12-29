// RECHERCHE : filtrer pendant que l'on écrit, sans recharger la page
// Chaque élément à filtrer porte data-cherchable (et data-categorie pour les livres)

const champRecherche = document.querySelector('#recherche');
const boutonsCategorie = document.querySelectorAll('[data-filtre-categorie]');
const resultat = document.querySelector('#resultat');
let categorieChoisie = '';

// "Étranger" devient "etranger" : on ignore les majuscules et les accents
function simplifier(texte) {
    return texte.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
}

function filtrer() {
    const mot = simplifier(champRecherche.value.trim());
    let nombre = 0;

    document.querySelectorAll('[data-cherchable]').forEach(function (element) {
        const bonMot = simplifier(element.dataset.cherchable).includes(mot);
        const bonneCategorie = categorieChoisie === '' || element.dataset.categorie === categorieChoisie;
        const visible = bonMot && bonneCategorie;

        element.hidden = !visible;

        // Un livre est dans le rayon et dans la liste : on le compte une seule fois
        if (visible && element.tagName === 'TR') {
            nombre++;
        }
    });

    resultat.textContent = nombre === 0 ? 'Aucun résultat. Essayez un autre mot.' : nombre + ' résultat(s)';
}

if (champRecherche && resultat) {
    const motDejaCherche = new URLSearchParams(location.search).get('q');

    champRecherche.addEventListener('input', function () {
        // Le serveur n'a envoyé qu'une partie des lignes : on redemande tout
        if (motDejaCherche && champRecherche.value === '') {
            champRecherche.form.submit();
            return;
        }
        filtrer();
    });

    boutonsCategorie.forEach(function (bouton) {
        bouton.addEventListener('click', function () {
            categorieChoisie = bouton.dataset.filtreCategorie;
            boutonsCategorie.forEach(function (autre) {
                autre.setAttribute('aria-pressed', autre === bouton);
            });
            filtrer();
        });
    });
}
