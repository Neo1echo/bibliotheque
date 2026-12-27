import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import Livres from './Pages/Livres';
import Sanctions from './Pages/Sanctions';
import Reservations from './Pages/Reservations';
import Login from './Pages/Login';
import Dashboard from './Pages/Dashboard';

const container = document.getElementById('app');
if (container) {
    const page = container.dataset.page;
    const pages = {
        login: Login,
        dashboard: Dashboard,
        livres: Livres,
        sanctions: Sanctions,
        reservations: Reservations,
    };
    const Component = pages[page] || Login;
    createRoot(container).render(React.createElement(Component));
}
