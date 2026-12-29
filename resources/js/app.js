import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

const applyTheme = (theme) => {
    const selected = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.dataset.theme = selected;
    document.querySelector('.bits-page')?.classList.toggle('bits-dark', selected === 'dark');

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        const icon = button.querySelector('[data-theme-icon]');
        const label = button.querySelector('.portal-theme-label');
        const activeModeLabel = selected === 'dark' ? 'Dark Mode' : 'Light Mode';
        const nextModeLabel = selected === 'dark' ? 'Light Mode' : 'Dark Mode';

        // Display the active theme, using the matching moon/sun icon.
        if (icon) icon.textContent = selected === 'dark' ? '☾' : '☀';
        if (label) label.textContent = activeModeLabel;
        button.setAttribute('aria-label', `${activeModeLabel} is active. Switch to ${nextModeLabel.toLowerCase()}`);
        button.setAttribute('title', `${activeModeLabel} is active`);
        button.setAttribute('aria-pressed', selected === 'dark' ? 'true' : 'false');
    });
};

const initialTheme = document.documentElement.dataset.theme || (() => {
    try { return localStorage.getItem('bits-theme') || 'light'; }
    catch (error) { return 'light'; }
})();
applyTheme(initialTheme);

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-theme-toggle]');
    if (!toggle) return;

    const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    applyTheme(nextTheme);
    try { localStorage.setItem('bits-theme', nextTheme); }
    catch (error) { /* Theme remains active for this page view. */ }
});

// If the browser restores a protected page from its back-forward cache after logout,
// force a server request so Laravel can enforce the current session.
window.addEventListener('pageshow', (event) => {
    if (event.persisted && document.body.matches('.portal-app, .portal-public')) {
        window.location.reload();
    }
});

Alpine.start();
