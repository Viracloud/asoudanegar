import './about-tabs.js';

const header = document.querySelector('.site-header');
const nav = header?.querySelector('.site-navigation');

if (nav) {
    const breakpoint = window.matchMedia('(min-width: 64rem)');
    const toggle = header.querySelector('[data-nav-toggle]');
    const disclosures = [...nav.querySelectorAll('[data-nav-disclosure]')];
    const anchors = [...nav.querySelectorAll('[data-nav-anchor]')];
    const pageLinks = nav.querySelectorAll('[data-current-page]');
    let openDisclosure = null;

    function setDisclosure(button, expanded) {
        button.setAttribute('aria-expanded', String(expanded));
        const submenu = document.getElementById(button.getAttribute('aria-controls'));
        submenu.hidden = !expanded;
        openDisclosure = expanded ? button : null;
        if (expanded) alignSubmenu();
    }

    function alignSubmenu() {
        if (!openDisclosure || !breakpoint.matches) return;

        const submenu = document.getElementById(openDisclosure.getAttribute('aria-controls'));
        submenu.classList.remove('site-nav-children--align-end');
        const bounds = submenu.getBoundingClientRect();
        if (bounds.left < 0 || bounds.right > document.documentElement.clientWidth) {
            submenu.classList.add('site-nav-children--align-end');
        }
    }

    function closeDisclosure(restoreFocus = false) {
        if (openDisclosure) {
            const button = openDisclosure;
            if (restoreFocus) button.focus();
            setDisclosure(button, false);
        }
    }

    function setMobileMenu(expanded) {
        toggle.setAttribute('aria-expanded', String(expanded));
        nav.hidden = !breakpoint.matches && !expanded;

        if (!expanded) closeDisclosure();
    }

    function syncCurrentLink() {
        const fragment = location.hash.slice(1);
        const hasCurrentAnchor = anchors.some(link => link.dataset.navAnchor === fragment);

        for (const link of anchors) {
            if (link.dataset.navAnchor === fragment) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        }

        for (const link of pageLinks) {
            if (hasCurrentAnchor) link.removeAttribute('aria-current');
            else link.setAttribute('aria-current', 'page');
        }
    }

    for (const button of disclosures) {
        setDisclosure(button, false);
        button.hidden = false;

        button.addEventListener('click', () => {
            const wasOpen = openDisclosure === button;
            closeDisclosure();
            if (!wasOpen) setDisclosure(button, true);
        });
    }

    header.classList.add('site-header--interactive');
    toggle.hidden = false;
    setMobileMenu(false);
    syncCurrentLink();

    toggle.addEventListener('click', () => {
        setMobileMenu(toggle.getAttribute('aria-expanded') !== 'true');
    });

    breakpoint.addEventListener('change', () => {
        if (breakpoint.matches && document.activeElement === toggle) {
            nav.hidden = false;
            nav.querySelector('a')?.focus();
        } else if (!breakpoint.matches && nav.contains(document.activeElement)) {
            toggle.focus();
        } else if (openDisclosure?.parentElement.contains(document.activeElement)) {
            openDisclosure.focus();
        }
        setMobileMenu(false);
    });

    header.addEventListener('focusout', event => {
        if (openDisclosure && event.relatedTarget && !openDisclosure.parentElement.contains(event.relatedTarget)) {
            closeDisclosure();
        }
    });

    document.addEventListener('click', event => {
        if (openDisclosure && !openDisclosure.parentElement.contains(event.target)) closeDisclosure();
        if (!header.contains(event.target) && !breakpoint.matches && !nav.hidden) {
            if (nav.contains(document.activeElement)) toggle.focus();
            setMobileMenu(false);
        }
    });

    header.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;

        if (openDisclosure) {
            closeDisclosure(true);
        } else if (!breakpoint.matches && !nav.hidden) {
            toggle.focus();
            setMobileMenu(false);
        } else {
            return;
        }

        event.preventDefault();
    });

    nav.addEventListener('click', event => {
        const link = event.target.closest('[data-nav-anchor]');
        if (!link || link.target || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        const destination = new URL(link.href);
        if (destination.origin !== location.origin || destination.pathname !== location.pathname) return;

        const section = document.getElementById(link.dataset.navAnchor);
        if (!section) return;

        section.setAttribute('tabindex', '-1');
        section.focus({ preventScroll: true });
        if (!breakpoint.matches) setMobileMenu(false);
        else closeDisclosure();
    });

    window.addEventListener('hashchange', syncCurrentLink);
    window.addEventListener('resize', alignSubmenu);

    new ResizeObserver(() => {
        document.documentElement.style.setProperty('--site-header-height', header.offsetHeight + 'px');
    }).observe(header);
}
