// FORMULAIRES : signaler une erreur sous le champ, avant l'envoi
// Laravel vérifie encore après l'envoi : JavaScript aide l'utilisateur, il ne protège pas le site.

// Le message qui correspond à l'erreur trouvée par le navigateur
function messageErreur(champ) {
    const etat = champ.validity;

    if (etat.valueMissing) {
        return champ.type === 'checkbox' ? 'Cochez cette case pour continuer.' : 'Remplissez ce champ.';
    }
    if (etat.typeMismatch) {
        return 'Écrivez une adresse comme nom@exemple.ma.';
    }
    if (etat.rangeUnderflow) {
        return 'Le minimum est ' + champ.min + '.';
    }
    if (etat.rangeOverflow) {
        return 'Le maximum est ' + champ.max + '.';
    }
    if (etat.patternMismatch) {
        return champ.title;
    }
    return 'Cette valeur est incorrecte.';
}

// Vérifier un champ : afficher ou enlever son message
function verifier(champ) {
    const bloc = champ.closest('.champ');
    let erreur = bloc.querySelector('.champ-erreur');

    if (champ.checkValidity()) {
        champ.removeAttribute('aria-invalid');
        if (erreur) {
            erreur.remove();
        }
        return true;
    }

    if (!erreur) {
        erreur = document.createElement('span');
        erreur.className = 'champ-erreur';
        erreur.id = 'erreur-' + champ.id;
        bloc.append(erreur);
    }
    erreur.textContent = messageErreur(champ);
    champ.setAttribute('aria-invalid', 'true');
    champ.setAttribute('aria-describedby', erreur.id);
    return false;
}

document.querySelectorAll('.formulaire').forEach(function (formulaire) {
    // On remplace les bulles du navigateur par nos messages
    formulaire.noValidate = true;
    const champs = Array.from(formulaire.querySelectorAll('.champ input, .champ select'));

    champs.forEach(function (champ) {
        // Corriger un champ enlève son erreur tout de suite
        champ.addEventListener('input', function () {
            if (champ.hasAttribute('aria-invalid')) {
                verifier(champ);
            }
        });
    });

    formulaire.addEventListener('submit', function (evenement) {
        const faux = champs.filter(function (champ) {
            return !verifier(champ);
        });

        if (faux.length > 0) {
            evenement.preventDefault();
            faux[0].focus();
        }
    });
});

// Le bouton "Afficher" d'un mot de passe
document.querySelectorAll('.mot-de-passe').forEach(function (bloc) {
    const champ = bloc.querySelector('input');
    const bouton = document.createElement('button');
    bouton.type = 'button';
    bouton.className = 'bouton bouton-secondaire';
    bouton.textContent = 'Afficher';

    bouton.addEventListener('click', function () {
        const cache = champ.type === 'password';
        champ.type = cache ? 'text' : 'password';
        bouton.textContent = cache ? 'Masquer' : 'Afficher';
    });

    bloc.append(bouton);
});
