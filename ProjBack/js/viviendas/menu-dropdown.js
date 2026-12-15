
document.addEventListener('DOMContentLoaded', () => {
    const menu = document.querySelector('.account-menu');

    if (!menu) return;

    const toggle = menu.querySelector('.account-menu-toggle');
    const panel = menu.querySelector('.account-menu-panel');

    if (!toggle || !panel) return;

    const openMenu = () => {
        panel.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
    };

    const closeMenu = (returnFocus = false) => {
        panel.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');

        if (returnFocus) {
            toggle.focus();
        }
    };

    const isOpen = () => !panel.hidden;

    toggle.addEventListener('click', () => {
        if (isOpen()) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    // Tancar amb Escape
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            closeMenu(true);
        }
    });

    // Tancar quan es clica fora del menú
    document.addEventListener('click', (event) => {
        if (isOpen() && !menu.contains(event.target)) {
            closeMenu();
        }
    });

    // Tancar quan el focus surt del menú
    menu.addEventListener('focusout', (event) => {
        if (!menu.contains(event.relatedTarget)) {
            closeMenu();
        }
    });
});
