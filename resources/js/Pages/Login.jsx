import { useState } from 'react';
import React from 'react';

export default function Login() {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);

    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    };

    function handleSubmit(e) {
        e.preventDefault();
        setError('');
        setLoading(true);

        fetch('/api/login', {
            method: 'POST',
            headers: headers,
            body: JSON.stringify({ email: email, password: password }),
        })
            .then(function (res) {
                if (!res.ok) {
                    return res.json().then(function (data) { throw new Error(data.message || 'Identifiants incorrects.'); });
                }
                return res.json();
            })
            .then(function (data) {
                window.location.href = data.redirect || '/';
            })
            .catch(function (err) {
                setError(err.message);
                setLoading(false);
            });
    }

    return React.createElement('div', { className: 'min-h-screen flex items-center justify-center bg-gradient-to-br from-[#0f172a] to-[#1e293b]' },
        React.createElement('div', { className: 'w-full max-w-md p-4' },
            React.createElement('div', { className: 'luxury-card p-8 fade-in' },
                React.createElement('div', { className: 'text-center mb-8' },
                    React.createElement('div', { className: 'w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center mx-auto mb-4' },
                        React.createElement('span', { className: 'text-3xl' }, '📚')
                    ),
                    React.createElement('h1', { className: 'text-3xl font-bold text-white font-serif mb-2' }, 'Bibliothèque'),
                    React.createElement('p', { className: 'text-blue-200 font-serif italic' }, 'Système de gestion de bibliothèque')
                ),
                React.createElement('form', { onSubmit: handleSubmit, className: 'space-y-5' },
                    error && React.createElement('div', { className: 'alert-error' }, '⚠ ' + error),
                    React.createElement('div', { className: 'space-y-2' },
                        React.createElement('label', { className: 'block text-sm font-medium text-blue-200' }, 'E-mail'),
                        React.createElement('input', {
                            type: 'email',
                            name: 'email',
                            value: email,
                            onChange: function (e) { return setEmail(e.target.value); },
                            className: 'input-luxury',
                            placeholder: 'exemple@biblio.ma',
                            required: true,
                        })
                    ),
                    React.createElement('div', { className: 'space-y-2' },
                        React.createElement('label', { className: 'block text-sm font-medium text-blue-200' }, 'Mot de passe'),
                        React.createElement('input', {
                            type: 'password',
                            name: 'password',
                            value: password,
                            onChange: function (e) { return setPassword(e.target.value); },
                            className: 'input-luxury',
                            placeholder: '••••••••',
                            required: true,
                        })
                    ),
                    React.createElement('button', {
                        type: 'submit',
                        disabled: loading,
                        className: 'btn-luxury w-full py-3',
                    }, loading ? 'Connexion...' : 'Se connecter'),
                ),
                React.createElement('div', { className: 'mt-6 pt-6 border-t border-white/10 text-center' },
                    React.createElement('p', { className: 'text-blue-100 text-sm font-medium' }, 'Comptes de test :'),
                    React.createElement('p', { className: 'text-blue-300 text-xs mt-1' }, 'admin@biblio.ma / Admin2026'),
                )
            )
        )
    );
}
