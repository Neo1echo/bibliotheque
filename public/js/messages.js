// MESSAGES : ajouter un bouton pour fermer chaque message

document.querySelectorAll('.message').forEach(function (message) {
    const bouton = document.createElement('button');
    bouton.type = 'button';
    bouton.className = 'bouton bouton-secondaire bouton-petit';
    bouton.textContent = 'Fermer';

    bouton.addEventListener('click', function () {
        message.remove();
    });

    message.append(bouton);
});
