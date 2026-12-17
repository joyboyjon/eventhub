/*
 * Butonul de meniu de pe ecranele mici: arata sau ascunde linkurile din header.
 */
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-menu]');

    if (!toggle || !menu) {
        return;
    }

    toggle.addEventListener('click', function () {
        const isOpen = menu.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(isOpen));
    });
});