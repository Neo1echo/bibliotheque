// TABLEAUX : trier en cliquant sur un titre de colonne

// "25/12/2026" devient "20261225", pour comparer deux dates comme des nombres
function valeurDeTri(texte) {
    const date = texte.match(/^(\d{2})\/(\d{2})\/(\d{4})(.*)$/);
    if (date) {
        return date[3] + date[2] + date[1] + date[4];
    }
    return texte;
}

function trier(tableau, numero, sens) {
    const corps = tableau.querySelector('tbody');
    const lignes = Array.from(corps.rows);

    lignes.sort(function (a, b) {
        const texteA = valeurDeTri(a.cells[numero].textContent.trim());
        const texteB = valeurDeTri(b.cells[numero].textContent.trim());
        // numeric : 9 vient avant 10. localeCompare range aussi les accents.
        return texteA.localeCompare(texteB, 'fr', { numeric: true }) * sens;
    });

    // append déplace chaque ligne à sa nouvelle place
    lignes.forEach(function (ligne) {
        corps.append(ligne);
    });
}

document.querySelectorAll('.tableau').forEach(function (bloc) {
    const tableau = bloc.querySelector('table');
    const titres = Array.from(tableau.querySelectorAll('th'));
    const estVide = tableau.querySelector('td.vide');

    // Sur téléphone, le CSS affiche data-titre devant chaque valeur
    tableau.querySelectorAll('tbody tr').forEach(function (ligne) {
        Array.from(ligne.cells).forEach(function (cellule, i) {
            cellule.dataset.titre = titres[i].textContent;
        });
    });
    bloc.classList.add('pret');

    if (estVide) {
        return;
    }

    titres.forEach(function (titre, numero) {
        if (titre.textContent === 'Action') {
            return;
        }

        const bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.textContent = titre.textContent;
        titre.replaceChildren(bouton);

        bouton.addEventListener('click', function () {
            const croissant = titre.getAttribute('aria-sort') !== 'ascending';

            titres.forEach(function (autre) {
                autre.removeAttribute('aria-sort');
            });
            titre.setAttribute('aria-sort', croissant ? 'ascending' : 'descending');

            trier(tableau, numero, croissant ? 1 : -1);
        });
    });
});
