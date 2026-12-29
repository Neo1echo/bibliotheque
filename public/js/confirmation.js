// CONFIRMATION : demander avant une action importante
// Dans Blade : <form data-confirmation="Voulez-vous vraiment supprimer ?">

const fenetre = document.querySelector('#confirmation');
let formulaireEnAttente = null;

document.querySelectorAll('form[data-confirmation]').forEach(function (formulaire) {
    formulaire.addEventListener('submit', function (evenement) {
        // 1. On arrête l'envoi
        evenement.preventDefault();

        // 2. On retient le formulaire et on pose la question
        formulaireEnAttente = formulaire;
        fenetre.querySelector('p').textContent = formulaire.dataset.confirmation;
        fenetre.querySelector('#confirmer').textContent = formulaire.querySelector('button').textContent;
        fenetre.showModal();
    });
});

if (fenetre) {
    // 3. Oui : on envoie. submit() ne relance pas l'événement ci-dessus.
    fenetre.querySelector('#confirmer').addEventListener('click', function () {
        formulaireEnAttente.submit();
    });

    // 4. Non : on ferme
    fenetre.querySelector('#refuser').addEventListener('click', function () {
        fenetre.close();
    });
}
