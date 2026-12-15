/*
 * JavaScript de l'application (ES6, sans bibliothèque) :
 *  - validation des formulaires côté client (confort, la sécurité reste côté serveur : SEC-13) ;
 *  - confirmation avant les actions sensibles ;
 *  - recherche instantanée du catalogue et des adhérents (fetch) ;
 *  - marquage des notifications comme lues sans rechargement.
 * Les données reçues sont toujours insérées avec textContent, jamais innerHTML (SEC-17),
 * et le jeton CSRF est envoyé dans l'en-tête X-CSRF-TOKEN (SEC-18).
 */
(() => {
    'use strict';
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    // ---------- Validation côté client ----------
    const isbnValide = (v) => {
        const s = v.replace(/[-\s]/g, '').toUpperCase();
        if (s === '') return true;
        if (/^\d{9}[\dX]$/.test(s)) {
            let t = 0;
            for (let i = 0; i < 10; i++) t += (s[i] === 'X' ? 10 : +s[i]) * (10 - i);
            return t % 11 === 0;
        }
        if (/^\d{13}$/.test(s)) {
            let t = 0;
            for (let i = 0; i < 12; i++) t += +s[i] * (i % 2 ? 3 : 1);
            return (10 - (t % 10)) % 10 === +s[12];
        }
        return false;
    };

    document.querySelectorAll('form[data-valider]').forEach((form) => {
        form.addEventListener('submit', (ev) => {
            form.querySelectorAll('[data-isbn]').forEach((c) => c.setCustomValidity(isbnValide(c.value) ? '' : 'ISBN invalide'));
            form.querySelectorAll('[data-identique]').forEach((c) => {
                const autre = form.querySelector('#' + c.dataset.identique);
                c.setCustomValidity(autre && autre.value !== c.value ? 'Différent' : '');
            });
            if (!form.checkValidity()) {
                ev.preventDefault();
                ev.stopPropagation();
                form.querySelector(':invalid')?.focus();
            }
            form.classList.add('was-validated');
        });
    });

    // ---------- Confirmation ----------
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (ev) => {
            if (!window.confirm(form.dataset.confirm)) ev.preventDefault();
        });
    });

    // ---------- Recherche instantanée du catalogue (F-CAT-05) ----------
    const formRecherche = document.querySelector('form[data-recherche-instantanee]');
    if (formRecherche) {
        const champ = formRecherche.querySelector('input[name="q"]');
        const critere = formRecherche.querySelector('select[name="critere"]');
        const zone = document.getElementById('resultats-instantanes');
        const classiques = document.getElementById('resultats-classiques');
        let minuteur;

        const afficher = (livres) => {
            zone.replaceChildren();
            if (livres.length === 0) {
                const p = document.createElement('div');
                p.className = 'list-group-item text-muted';
                p.textContent = 'Aucun ouvrage trouvé.';
                zone.append(p);
            }
            livres.forEach((l) => {
                const a = document.createElement('a');
                a.href = l.url;
                a.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2';
                const texte = document.createElement('div');
                const titre = document.createElement('strong');
                titre.textContent = l.titre;
                const infos = document.createElement('div');
                infos.className = 'small text-muted';
                infos.textContent = `${l.auteurs} · ${l.categorie} · cote ${l.cote}`;
                texte.append(titre, infos);
                const badge = document.createElement('span');
                badge.className = 'badge ' + (l.disponibles > 0 ? 'text-bg-success' : 'text-bg-secondary');
                badge.textContent = `${l.disponibles} / ${l.total} disponible(s)`;
                a.append(texte, badge);
                zone.append(a);
            });
            zone.classList.remove('d-none');
            classiques?.classList.add('d-none');
        };

        const lancer = () => {
            const q = champ.value.trim();
            if (q.length < 2) {
                zone.classList.add('d-none');
                classiques?.classList.remove('d-none');
                return;
            }
            const url = new URL(formRecherche.dataset.rechercheInstantanee, window.location.origin);
            url.searchParams.set('q', q);
            url.searchParams.set('critere', critere.value);
            fetch(url, { headers: { Accept: 'application/json' } })
                .then((r) => (r.ok ? r.json() : Promise.reject(r.status)))
                .then(afficher)
                .catch(() => {});
        };
        champ.addEventListener('input', () => { clearTimeout(minuteur); minuteur = setTimeout(lancer, 250); });
        critere.addEventListener('change', lancer);
    }

    // ---------- Recherche d'adhérent au guichet ----------
    const champAdherent = document.querySelector('[data-recherche-adherent]');
    if (champAdherent) {
        const zone = document.getElementById('suggestions-adherents');
        let minuteur;
        champAdherent.addEventListener('input', () => {
            clearTimeout(minuteur);
            minuteur = setTimeout(() => {
                const q = champAdherent.value.trim();
                zone.replaceChildren();
                if (q.length < 2) return;
                const url = new URL(champAdherent.dataset.rechercheAdherent, window.location.origin);
                url.searchParams.set('q', q);
                fetch(url, { headers: { Accept: 'application/json' } })
                    .then((r) => r.json())
                    .then((liste) => liste.forEach((a) => {
                        const b = document.createElement('button');
                        b.type = 'button';
                        b.className = 'list-group-item list-group-item-action';
                        b.textContent = `${a.numero} · ${a.nom} · ${a.emprunts} emprunt(s)${a.exclu ? ' · EXCLU' : ''}`;
                        b.addEventListener('click', () => { champAdherent.value = a.numero; champAdherent.form.submit(); });
                        zone.append(b);
                    }))
                    .catch(() => {});
            }, 250);
        });
    }

    // ---------- Notifications : marquer comme lue sans rechargement (F-ESP-03) ----------
    document.querySelectorAll('form[data-marquer-lue]').forEach((form) => {
        form.addEventListener('submit', (ev) => {
            ev.preventDefault();
            fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            })
                .then((r) => (r.ok ? r.json() : Promise.reject(r.status)))
                .then((d) => {
                    form.closest('[data-notification]')?.classList.remove('list-group-item-warning');
                    form.remove();
                    const compteur = document.getElementById('compteur-notifications');
                    if (compteur) {
                        compteur.textContent = d.non_lues;
                        compteur.classList.toggle('d-none', d.non_lues === 0);
                    }
                })
                .catch(() => form.submit());
        });
    });
})();
