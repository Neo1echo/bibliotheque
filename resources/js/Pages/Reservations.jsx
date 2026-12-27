import { useState, useEffect } from 'react';
import React from 'react';

export default function Reservations() {
    const [reservations, setReservations] = useState([]);
    const [adherents, setAdherents] = useState([]);
    const [livres, setLivres] = useState([]);
    const [adherentId, setAdherentId] = useState('');
    const [livreId, setLivreId] = useState('');
    const [dateReservation, setDateReservation] = useState('');
    const [error, setError] = useState(null);
    const [loading, setLoading] = useState(false);

    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    };

    useEffect(function () {
        setLoading(true);
        setError(null);
        fetch('/api/adherents', { headers })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur chargement adhérents (' + res.status + ')');
                return res.json();
            })
            .then(function (data) {
                setAdherents(data || []);
            })
            .catch(function (err) { setError(err.message); });

        fetch('/api/livres', { headers })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur chargement livres (' + res.status + ')');
                return res.json();
            })
            .then(function (data) {
                setLivres(data || []);
                setLoading(false);
            })
            .catch(function (err) {
                setError(err.message);
                setLoading(false);
            });

        fetch('/api/reservations', { headers })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur chargement reservations (' + res.status + ')');
                return res.json();
            })
            .then(function (data) {
                setReservations(data || []);
            })
            .catch(function (err) { setError(err.message); });
    }, []);

    function ajouter(e) {
        e.preventDefault();
        setError(null);
        setLoading(true);
        fetch('/api/reservations', {
            method: 'POST',
            headers: headers,
            body: JSON.stringify({ adherent_id: adherentId, livre_id: livreId, date_reservation: dateReservation }),
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur lors de l\'ajout');
                return res.json();
            })
            .then(function (data) {
                setReservations([].concat(reservations, [data]));
                setAdherentId('');
                setLivreId('');
                setDateReservation('');
                setLoading(false);
            })
            .catch(function (err) {
                setError(err.message);
                setLoading(false);
            });
    }

    function supprimer(id) {
        if (!confirm('Supprimer cette réservation ?')) return;
        fetch('/api/reservations/' + id, {
            method: 'DELETE',
            headers: headers,
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur lors de la suppression');
                setReservations(reservations.filter(function (r) { return r.id !== id; }));
            })
            .catch(function (err) { setError(err.message); });
    }

    return React.createElement('div', { className: 'min-h-screen fade-in' },
        React.createElement('nav', { className: 'nav-luxury' },
            React.createElement('div', { className: 'container mx-auto px-6 py-4' },
                React.createElement('div', { className: 'flex justify-between items-center' },
                    React.createElement('a', { href: '/', className: 'nav-brand' }, 'BIBLIOTHÈQUE'),
                    React.createElement('div', { className: 'flex items-center gap-4' },
                        React.createElement('a', { href: '/react-livres', className: 'nav-link' }, 'Livres'),
                        React.createElement('a', { href: '/react-sanctions', className: 'nav-link' }, 'Sanctions'),
                        React.createElement('a', { href: '/react-reservations', className: 'nav-link active' }, 'Réservations'),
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
            loading && React.createElement('div', { className: 'alert-success mb-6' }, 'Chargement des données...'),
            React.createElement('div', { className: 'flex justify-between items-end mb-8' },
                React.createElement('div', null,
                    React.createElement('h1', { className: 'text-3xl font-bold text-white font-serif mb-2' }, 'Gestion des Réservations'),
                    React.createElement('p', { className: 'text-blue-200 font-serif' }, 'Files de réservation des livres')
                ),
                React.createElement('a', { href: '/', className: 'btn-luxury-gold px-4 py-2 text-sm' }, '← Retour')
            ),
            React.createElement('div', { className: 'luxury-card p-8 mb-10' },
                React.createElement('h2', { className: 'text-xl font-bold text-white mb-6 font-serif' }, 'Nouvelle réservation'),
                React.createElement('form', { onSubmit: ajouter, className: 'grid grid-cols-1 md:grid-cols-4 gap-6' },
                    React.createElement('div', { className: 'space-y-2' },
                        React.createElement('label', { className: 'block text-sm font-medium text-blue-200' }, 'Adhérent'),
                        React.createElement('select', {
                            name: 'adherent_id',
                            value: adherentId,
                            onChange: function (e) { return setAdherentId(e.target.value); },
                            className: 'select-luxury',
                            required: true,
                        },
                            React.createElement('option', { value: '' }, '-- Choisir un adhérent --'),
                            adherents.map(function (a) {
                                return React.createElement('option', { key: a.id, value: a.id }, (a.nomComplet || a.nom || 'Adhérent #' + a.id) + ' - ' + (a.numero_adherent || ''));
                            })
                        )
                    ),
                    React.createElement('div', { className: 'space-y-2' },
                        React.createElement('label', { className: 'block text-sm font-medium text-blue-200' }, 'Livre'),
                        React.createElement('select', {
                            name: 'livre_id',
                            value: livreId,
                            onChange: function (e) { return setLivreId(e.target.value); },
                            className: 'select-luxury',
                            required: true,
                        },
                            React.createElement('option', { value: '' }, '-- Choisir un livre --'),
                            livres.map(function (l) {
                                return React.createElement('option', { key: l.id, value: l.id }, l.titre + ' (' + l.cote + ')');
                            })
                        )
                    ),
                    React.createElement('div', { className: 'space-y-2' },
                        React.createElement('label', { className: 'block text-sm font-medium text-blue-200' }, 'Date'),
                        React.createElement('input', {
                            type: 'date',
                            name: 'date_reservation',
                            value: dateReservation,
                            onChange: function (e) { return setDateReservation(e.target.value); },
                            className: 'input-luxury',
                            required: true,
                        })
                    ),
                    React.createElement('div', { className: 'col-span-4 flex items-end' },
                        React.createElement('button', {
                            type: 'submit',
                            disabled: loading,
                            className: 'btn-luxury py-3',
                        }, loading ? 'Ajout...' : 'Ajouter la réservation'),
                    )
                )
            ),
            React.createElement('div', { className: 'luxury-card p-0' },
                React.createElement('div', { className: 'overflow-x-auto' },
                    React.createElement('table', { className: 'table-luxury' },
                        React.createElement('thead', null,
                            React.createElement('tr', null,
                                React.createElement('th', null, 'ID'),
                                React.createElement('th', null, 'Adhérent'),
                                React.createElement('th', null, 'Livre'),
                                React.createElement('th', null, 'Date'),
                                React.createElement('th', null, 'Action')
                            )
                        ),
                        React.createElement('tbody', null,
                            reservations.map(function (r) {
                                return React.createElement('tr', { key: r.id },
                                    React.createElement('td', null, '#' + r.id),
                                    React.createElement('td', null, r.adherent ? r.adherent.nomComplet : r.adherent_id),
                                    React.createElement('td', null, r.livre ? r.livre.titre : r.livre_id),
                                    React.createElement('td', null, r.date_reservation),
                                    React.createElement('td', null,
                                        React.createElement('button', {
                                            onClick: function () { return supprimer(r.id); },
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
