// MENU : ouvrir et fermer le menu sur téléphone

const boutonMenu = document.querySelector('#bouton-menu');
const menu = document.querySelector('#menu');

if (boutonMenu) {
    function changerMenu(ouvert) {
        menu.classList.toggle('ouvert', ouvert);
        boutonMenu.setAttribute('aria-expanded', ouvert);
        boutonMenu.textContent = ouvert ? 'Fermer' : 'Menu';
    }

    boutonMenu.addEventListener('click', function () {
        changerMenu(!menu.classList.contains('ouvert'));
    });

    // La touche Échap ferme le menu
    document.addEventListener('keydown', function (evenement) {
        if (evenement.key === 'Escape') {
            changerMenu(false);
        }
    });
}
