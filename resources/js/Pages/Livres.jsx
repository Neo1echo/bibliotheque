import { useState, useEffect } from 'react';
import React from 'react';

export default function Livres() {
    const [livres, setLivres] = useState([]);
    const [titre, setTitre] = useState('');
    const [auteur, setAuteur] = useState('');
    const [error, setError] = useState(null);

    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    };

    useEffect(function () {
        fetch('/api/livres', { headers })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur serveur (' + res.status + ')');
                return res.json();
            })
            .then(function (data) { setLivres(data); })
            .catch(function (err) { setError(err.message); });
    }, []);

    function ajouter(e) {
        e.preventDefault();
        setError(null);
        fetch('/api/livres', {
            method: 'POST',
            headers: headers,
            body: JSON.stringify({ titre: titre, auteur: auteur }),
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur lors de l\'ajout');
                return res.json();
            })
            .then(function (data) {
                setLivres([].concat(livres, [data]));
                setTitre('');
                setAuteur('');
            })
            .catch(function (err) { setError(err.message); });
    }

    function supprimer(id) {
        if (!confirm('Supprimer ce livre ?')) return;
        fetch('/api/livres/' + id, {
            method: 'DELETE',
            headers: headers,
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur lors de la suppression');
                setLivres(livres.filter(function (l) { return l.id !== id; }));
            })
            .catch(function (err) { setError(err.message); });
    }

    return React.createElement('div', { className: 'min-h-screen fade-in' },
        React.createElement('nav', { className: 'nav-luxury' },
            React.createElement('div', { className: 'container mx-auto px-6 py-4' },
                React.createElement('div', { className: 'flex justify-between items-center' },
                    React.createElement('a', { href: '/', className: 'nav-brand' }, 'BIBLIOTHÈQUE'),
                    React.createElement('div', { className: 'flex items-center gap-4' },
                        React.createElement('a', { href: '/react-livres', className: 'nav-link active' }, 'Livres'),
                        React.createElement('a', { href: '/react-sanctions', className: 'nav-link' }, 'Sanctions'),
                        React.createElement('a', { href: '/react-reservations', className: 'nav-link' }, 'Réservations'),
                        React.createElement('button', {
                            onClick: function () {
                                fetch('/api/logout', {
                                    method: 'POST',
                                    headers: headers,
                                }).then(function () { window.location.href = '/login'; });
                            },
                            className: 'btn-luxury-gold px-4 py-2 text-sm font-medium',
                        }, 'Déconnexion')
                    )
                )
            )
        ),
        React.createElement('main', { className: 'container mx-auto px-6 py-12' },
            error && React.createElement('div', { className: 'alert-error mb-6' }, '⚠ ' + error),
            React.createElement('div', { className: 'flex justify-between items-end mb-8' },
                React.createElement('div', null,
                    React.createElement('h1', { className: 'text-3xl font-bold text-white font-serif mb-2' }, 'Gestion des Livres'),
                    React.createElement('p', { className: 'text-blue-200 font-serif' }, 'Catalogue des ouvrages de la bibliothèque')
                ),
                React.createElement('a', { href: '/', className: 'btn-luxury-gold px-4 py-2 text-sm' }, '← Retour')
            ),
            React.createElement('div', { className: 'luxury-card p-8 mb-10' },
                React.createElement('h2', { className: 'text-xl font-bold text-white mb-6 font-serif' }, 'Ajouter un livre'),
                React.createElement('form', { onSubmit: ajouter, className: 'grid grid-cols-1 md:grid-cols-3 gap-6' },
                    React.createElement('div', { className: 'space-y-2' },
                        React.createElement('label', { className: 'block text-sm font-medium text-blue-200' }, 'Titre'),
                        React.createElement('input', {
                            type: 'text',
                            name: 'titre',
                            value: titre,
                            onChange: function (e) { return setTitre(e.target.value); },
                            className: 'input-luxury',
                            placeholder: 'Titre du livre',
                            required: true,
                        })
                    ),
                    React.createElement('div', { className: 'space-y-2' },
                        React.createElement('label', { className: 'block text-sm font-medium text-blue-200' }, 'Auteur'),
                        React.createElement('input', {
                            type: 'text',
                            name: 'auteur',
                            value: auteur,
                            onChange: function (e) { return setAuteur(e.target.value); },
                            className: 'input-luxury',
                            placeholder: 'Nom de l\'auteur',
                            required: true,
                        })
                    ),
                    React.createElement('div', { className: 'flex items-end' },
                        React.createElement('button', { type: 'submit', className: 'btn-luxury py-3' }, 'Ajouter'),
                    )
                )
            ),
            React.createElement('div', { className: 'luxury-card p-0' },
                React.createElement('div', { className: 'overflow-x-auto' },
                    React.createElement('table', { className: 'table-luxury' },
                        React.createElement('thead', null,
                            React.createElement('tr', null,
                                React.createElement('th', null, 'ID'),
                                React.createElement('th', null, 'Titre'),
                                React.createElement('th', null, 'Auteur'),
                                React.createElement('th', null, 'Catégorie'),
                                React.createElement('th', null, 'Action')
                            )
                        ),
                        React.createElement('tbody', null,
                            livres.map(function (livre) {
                                return React.createElement('tr', { key: livre.id },
                                    React.createElement('td', null, '#' + livre.id),
                                    React.createElement('td', null, livre.titre),
                                    React.createElement('td', null, livre.auteur),
                                    React.createElement('td', null,
                                        React.createElement('span', { className: 'badge-luxury badge-success' },
                                            livre.categorie ? livre.categorie.nom : '—'
                                        )
                                    ),
                                    React.createElement('td', null,
                                        React.createElement('button', {
                                            onClick: function () { return supprimer(livre.id); },
                                            className: 'btn-danger',
                                        }, 'Supprimer')
                                    )
                                );
                            })
                        )
                    )
                )
            )
        )
    );
}
