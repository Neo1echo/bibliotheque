import { useState, useEffect } from 'react';
import React from 'react';

export default function Sanctions() {
    const [sanctions, setSanctions] = useState([]);
    const [adherents, setAdherents] = useState([]);
    const [adherentId, setAdherentId] = useState('');
    const [type, setType] = useState('avertissement');
    const [motif, setMotif] = useState('');
    const [dateFin, setDateFin] = useState('');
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

        fetch('/api/sanctions', { headers })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur chargement sanctions (' + res.status + ')');
                return res.json();
            })
            .then(function (data) {
                setSanctions(data || []);
                setLoading(false);
            })
            .catch(function (err) {
                setError(err.message);
                setLoading(false);
            });
    }, []);

    function ajouter(e) {
        e.preventDefault();
        setError(null);
        setLoading(true);
        fetch('/api/sanctions', {
            method: 'POST',
            headers: headers,
            body: JSON.stringify({ adherent_id: adherentId, type: type, motif: motif, date_fin: dateFin }),
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur lors de l\'ajout');
                return res.json();
            })
            .then(function (data) {
                setSanctions([].concat(sanctions, [data]));
                setAdherentId('');
                setType('avertissement');
                setMotif('');
                setDateFin('');
                setLoading(false);
            })
            .catch(function (err) {
                setError(err.message);
                setLoading(false);
            });
    }

    function supprimer(id) {
        if (!confirm('Supprimer cette sanction ?')) return;
        fetch('/api/sanctions/' + id, {
            method: 'DELETE',
            headers: headers,
        })
            .then(function (res) {
                if (!res.ok) throw new Error('Erreur lors de la suppression');
                setSanctions(sanctions.filter(function (s) { return s.id !== id; }));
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
                        React.createElement('a', { href: '/react-sanctions', className: 'nav-link active' }, 'Sanctions'),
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
            loading && React.createElement('div', { className: 'alert-success mb-6' }, 'Chargement des données...'),
            React.createElement('div', { className: 'flex justify-between items-end mb-8' },
                React.createElement('div', null,
                    React.createElement('h1', { className: 'text-3xl font-bold text-white font-serif mb-2' }, 'Gestion des Sanctions'),
                    React.createElement('p', { className: 'text-blue-200 font-serif' }, 'Suivi des sanctions des adhérents')
                ),
                React.createElement('a', { href: '/', className: 'btn-luxury-gold px-4 py-2 text-sm' }, '← Retour')
            ),
            React.createElement('div', { className: 'luxury-card p-8 mb-10' },
                React.createElement('h2', { className: 'text-xl font-bold text-white mb-6 font-serif' }, 'Nouvelle sanction'),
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
                        React.createElement('label', { className: 'block text-sm font-medium text-blue-200' }, 'Type'),
                        React.createElement('select', {
                            name: 'type',
                            value: type,
                            onChange: function (e) { return setType(e.target.value); },
                            className: 'select-luxury',
                        },
                            React.createElement('option', { value: 'avertissement' }, 'Avertissement'),
                            React.createElement('option', { value: 'exclusion' }, 'Exclusion')
                        )
                    ),
                    React.createElement('div', { className: 'col-span-2 space-y-2' },
                        React.createElement('label', { className: 'block text-sm font-medium text-blue-200' }, 'Motif'),
                        React.createElement('textarea', {
                            name: 'motif',
                            value: motif,
                            onChange: function (e) { return setMotif(e.target.value); },
                            className: 'input-luxury',
                            rows: 3,
                            placeholder: 'Motif de la sanction',
                            required: true,
                        })
                    ),
                    React.createElement('div', { className: 'space-y-2' },
                        React.createElement('label', { className: 'block text-sm font-medium text-blue-200' }, 'Date de fin'),
                        React.createElement('input', {
                            type: 'date',
                            name: 'date_fin',
                            value: dateFin,
                            onChange: function (e) { return setDateFin(e.target.value); },
                            className: 'input-luxury',
                            required: true,
                        })
                    ),
                    React.createElement('div', { className: 'col-span-4 flex items-end' },
                        React.createElement('button', {
                            type: 'submit',
                            disabled: loading,
                            className: 'btn-luxury py-3',
                        }, loading ? 'Ajout...' : 'Ajouter la sanction'),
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
                                React.createElement('th', null, 'Type'),
                                React.createElement('th', null, 'Motif'),
                                React.createElement('th', null, 'Date fin'),
                                React.createElement('th', null, 'Action')
                            )
                        ),
                        React.createElement('tbody', null,
                            sanctions.map(function (s) {
                                return React.createElement('tr', { key: s.id },
                                    React.createElement('td', null, '#' + s.id),
                                    React.createElement('td', null, s.adherent ? s.adherent.nomComplet : s.adherent_id),
                                    React.createElement('td', null,
                                        React.createElement('span', { className: 'status-badge ' + (s.type === 'exclusion' ? 'status-exclusion' : 'status-actif') }, s.type)
                                    ),
                                    React.createElement('td', null, s.motif),
                                    React.createElement('td', null, s.date_fin),
                                    React.createElement('td', null,
                                        React.createElement('button', {
                                            onClick: function () { return supprimer(s.id); },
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
