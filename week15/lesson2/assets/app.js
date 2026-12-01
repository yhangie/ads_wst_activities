// assets/app.js
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('status-note');
    if (el) {
        el.textContent = 'External script loaded cleanly under CSP.';
    }
});