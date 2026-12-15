// Graphiques du tableau de bord (F-STA-02) avec Chart.js, servi par l'application
(() => {
    // Pas d'animation : affichage immédiat, et respect des utilisateurs sensibles aux mouvements
    Chart.defaults.animation = false;
    const d = JSON.parse(document.getElementById('donnees-graphiques').textContent);
    const palette = ['#1e40af', '#0f766e', '#b45309', '#7c3aed', '#be123c', '#15803d', '#0369a1', '#a16207', '#4b5563'];
    new Chart(document.getElementById('graphe-mois'), {
        type: 'bar',
        data: { labels: d.mois.labels, datasets: [{ label: 'Emprunts', data: d.mois.data, backgroundColor: '#1e40af' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
    });
    new Chart(document.getElementById('graphe-categories'), {
        type: 'doughnut',
        data: { labels: d.categories.labels, datasets: [{ data: d.categories.data, backgroundColor: palette }] },
        options: { plugins: { legend: { position: 'bottom' } } },
    });
    new Chart(document.getElementById('graphe-top'), {
        type: 'bar',
        data: { labels: d.top.labels, datasets: [{ label: 'Emprunts', data: d.top.data, backgroundColor: '#0f766e' }] },
        options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } },
    });
})();
