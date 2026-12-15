// Copie Bootstrap, Bootstrap Icons et Chart.js dans public/vendor (fichiers servis par l'application, section 9)
import { cpSync, mkdirSync } from 'node:fs';
const d = 'public/vendor';
mkdirSync(d, { recursive: true });
cpSync('node_modules/bootstrap/dist/css/bootstrap.min.css', `${d}/bootstrap/bootstrap.min.css`);
cpSync('node_modules/bootstrap/dist/js/bootstrap.bundle.min.js', `${d}/bootstrap/bootstrap.bundle.min.js`);
cpSync('node_modules/bootstrap-icons/font/bootstrap-icons.min.css', `${d}/bootstrap-icons/bootstrap-icons.min.css`);
cpSync('node_modules/bootstrap-icons/font/fonts', `${d}/bootstrap-icons/fonts`, { recursive: true });
cpSync('node_modules/chart.js/dist/chart.umd.js', `${d}/chartjs/chart.umd.js`);
console.log('Assets copiés dans public/vendor');
