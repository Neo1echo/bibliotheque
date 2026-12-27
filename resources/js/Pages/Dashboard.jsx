import { useEffect, useState } from 'react';
import React from 'react';

export default function Dashboard() {
    const [stats, setStats] = useState({
        livres: 0,
        sanctions: 0,
        reservations: 0,
        adherents: 0,
    });
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    const headers = {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    };

    useEffect(function () {
        Promise.all([
            fetch('/api/livres', { headers }),
            fetch('/api/sanctions', { headers }),
            fetch('/api/reservations', { headers }),
            fetch('/api/adherents', { headers }),
        ]).then(function (results) {
            return Promise.all(results.map(function (res) {
                if (!res.ok) throw new Error('Erreur serveur (' + res.status + ')');
                return res.json();
            }));
        }).then(function (results) {
            setStats({
                livres: results[0].length,
                sanctions: results[1].length,
                reservations: results[2].length,
                adherents: results[3].length,
            });
            setLoading(false);
        }).catch(function (err) {
            setError(err.message);
            setLoading(false);
        });
    }, []);

    return React.createElement('div', { className: 'min-h-screen fade-in' },
        React.createElement('nav', { className: 'nav-luxury' },
            React.createElement('div', { className: 'container mx-auto px-6 py-4' },
                React.createElement('div', { className: 'flex justify-between items-center' },
                    React.createElement('a', { href: '/', className: 'nav-brand' }, 'BIBLIOTHÈQUE'),
                    React.createElement('div', { className: 'flex items-center gap-4' },
                        React.createElement('a', { href: '/react-livres', className: 'nav-link' }, 'Livres'),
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
            React.createElement('div', { className: 'flex justify-between items-start mb-10' },
                React.createElement('div', null,
                    React.createElement('h1', { className: 'text-4xl font-bold text-white font-serif mb-2' }, 'Tableau de bord'),
                    React.createElement('p', { className: 'text-blue-200 font-serif text-lg' }, 'Bienvenue dans votre espace de gestion')
                ),
                React.createElement('div', { className: 'text-right' },
                    React.createElement('div', { className: 'text-blue-400 text-xs font-mono mb-1' }, new Date().toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }))
                )
            ),
            React.createElement('div', { className: 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12' },
                React.createElement('div', { className: 'stats-card fade-in' },
                    React.createElement('h3', null, 'Livres'),
                    React.createElement('div', { className: 'number text-blue-400' }, stats.livres),
                    React.createElement('p', { className: 'text-blue-300 text-xs mt-2' }, 'ouvrages disponibles')
                ),
                React.createElement('div', { className: 'stats-card fade-in' },
                    React.createElement('h3', null, 'Sanctions'),
                    React.createElement('div', { className: 'number text-red-400' }, stats.sanctions),
                    React.createElement('p', { className: 'text-red-300 text-xs mt-2' }, 'sanctions actives')
                ),
                React.createElement('div', { className: 'stats-card fade-in' },
                    React.createElement('h3', null, 'Réservations'),
                    React.createElement('div', { className: 'number text-green-400' }, stats.reservations),
                    React.createElement('p', { className: 'text-green-300 text-xs mt-2' }, 'en attente')
                ),
                React.createElement('div', { className: 'stats-card fade-in' },
                    React.createElement('h3', null, 'Adhérents'),
                    React.createElement('div', { className: 'number text-purple-400' }, stats.adherents),
                    React.createElement('p', { className: 'text-purple-300 text-xs mt-2' }, 'membres inscrits')
                )
            ),
            React.createElement('div', { className: 'grid grid-cols-1 lg:grid-cols-3 gap-6' },
                React.createElement('div', { className: 'luxury-card p-8' },
                    React.createElement('h3', { className: 'text-xl font-bold text-white mb-6 font-serif' }, '📚 Gestion des Livres'),
                    React.createElement('p', { className: 'text-blue-200 text-sm mb-6' }, 'Ajouter, modifier et consulter les ouvrages de la bibliothèque'),
                    React.createElement('a', { href: '/react-livres', className: 'btn-luxury text-center w-full' }, 'Accéder aux livres →')
                ),
                React.createElement('div', { className: 'luxury-card p-8' },
                    React.createElement('h3', { className: 'text-xl font-bold text-white mb-6 font-serif' }, '⚖️ Gestion des Sanctions'),
                    React.createElement('p', { className: 'text-red-200 text-sm mb-6' }, 'Créer et suivre les sanctions des adhérents'),
                    React.createElement('a', { href: '/react-sanctions', className: 'btn-luxury text-center w-full' }, 'Accéder aux sanctions →')
                ),
                React.createElement('div', { className: 'luxury-card p-8' },
                    React.createElement('h3', { className: 'text-xl font-bold text-white mb-6 font-serif' }, '📅 Gestion des Réservations'),
                    React.createElement('p', { className: 'text-green-200 text-sm mb-6' }, 'Gérer les files de réservation des livres'),
                    React.createElement('a', { href: '/react-reservations', className: 'btn-luxury text-center w-full' }, 'Accéder aux réservations →')
                )
            )
        ),
        React.createElement('footer', { className: 'footer-luxury fade-in' },
            React.createElement('p', null, '📚 Bibliothèque Universitaire · Projet Laravel + React · 2026')
        )
    );
}
