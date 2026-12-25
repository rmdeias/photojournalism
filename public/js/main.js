document.addEventListener('DOMContentLoaded', () => {

    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.main-navigation');

    if (!menuToggle || !navigation) {
        return;
    }

    function openMenu() {
        menuToggle.classList.add('is-open');
        navigation.classList.add('is-open');

        menuToggle.setAttribute('aria-expanded', 'true');
        menuToggle.setAttribute('aria-label', 'Close navigation menu');
    }

    function closeMenu() {
        menuToggle.classList.remove('is-open');
        navigation.classList.remove('is-open');

        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Open navigation menu');
    }

    menuToggle.addEventListener('click', () => {
        const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';

        if (isOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    // Fermer le menu après avoir cliqué sur un lien
    navigation.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    // Fermer avec la touche Escape
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });

    // Réinitialiser le menu lors du passage en desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth > 900) {
            closeMenu();
        }
    });

    document.addEventListener('contextmenu', (event) => {
        if (event.target.closest('img')) {
            event.preventDefault();
        }
    });

    document.addEventListener('dragstart', (event) => {
        if (event.target.closest('img')) {
            event.preventDefault();
        }
    });

    document.addEventListener('selectstart', (event) => {
        if (event.target.closest('img')) {
            event.preventDefault();
        }
    });

});
