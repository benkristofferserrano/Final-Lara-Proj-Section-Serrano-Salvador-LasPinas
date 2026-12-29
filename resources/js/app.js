import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

const applyTheme = (theme) => {
    const selected = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.dataset.theme = selected;

    // The homepage has its own visual shell; keep it in sync with the global theme.
    document.querySelector('.bits-page')?.classList.toggle('bits-dark', selected === 'dark');

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        const icon = button.querySelector('[data-theme-icon]');
        const label = button.querySelector('.portal-theme-label');
        const nextLabel = selected === 'dark' ? 'Light Mode' : 'Dark Mode';
        if (icon) icon.textContent = selected === 'dark' ? '☀' : '☾';
        if (label) label.textContent = nextLabel;
        button.setAttribute('aria-label', `Switch to ${nextLabel.toLowerCase()}`);
        button.setAttribute('title', `Switch to ${nextLabel.toLowerCase()}`);
        button.setAttribute('aria-pressed', selected === 'dark' ? 'true' : 'false');
    });
};

const initialTheme = document.documentElement.dataset.theme || 'light';
applyTheme(initialTheme);

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-theme-toggle]');
    if (!toggle) return;
    const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    applyTheme(nextTheme);
    try { localStorage.setItem('bits-theme', nextTheme); } catch (error) { /* Theme still works for this page view. */ }
});

Alpine.start();
