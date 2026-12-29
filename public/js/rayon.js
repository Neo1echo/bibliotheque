// RAYON : ouvrir la fiche d'un livre, et choisir entre le rayon et la liste

// 1. Cliquer sur un livre ouvre la fenêtre <dialog> placée juste après lui
document.querySelectorAll('.livre').forEach(function (livre) {
    const fiche = livre.nextElementSibling;

    livre.addEventListener('click', function () {
        fiche.showModal();
    });

    fiche.querySelector('[data-fermer]').addEventListener('click', function () {
        fiche.close();
    });
});

// 2. Les boutons "Rayon" et "Liste"
const boutonsVue = document.querySelectorAll('[data-vue]');

function montrerVue(vue) {
    document.querySelector('#vue-rayon').hidden = vue !== 'rayon';
    document.querySelector('#vue-liste').hidden = vue !== 'liste';
    boutonsVue.forEach(function (bouton) {
        bouton.setAttribute('aria-pressed', bouton.dataset.vue === vue);
    });
}

if (boutonsVue.length > 0) {
    boutonsVue.forEach(function (bouton) {
        bouton.addEventListener('click', function () {
            montrerVue(bouton.dataset.vue);
            // Le navigateur retient ce choix pour la prochaine visite
            localStorage.setItem('vue', bouton.dataset.vue);
        });
    });

    montrerVue(localStorage.getItem('vue') === 'liste' ? 'liste' : 'rayon');
}
