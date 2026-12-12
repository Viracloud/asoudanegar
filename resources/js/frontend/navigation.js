import './about-tabs.js';
import './activities-slider.js';

const backToTop = document.querySelector('.back-to-top');

if (backToTop) {
    let scrollFrame = null;

    function updateBackToTop() {
        const scrollRange = document.documentElement.scrollHeight - window.innerHeight;
        const progress = scrollRange > 0 ? Math.min(100, Math.max(0, window.scrollY / scrollRange * 100)) : 0;
        const visible = window.scrollY > 0;
        backToTop.hidden = !visible;
        backToTop.setAttribute('aria-hidden', String(!visible));
        backToTop.tabIndex = visible ? 0 : -1;
        backToTop.classList.toggle('is-visible', visible);
        backToTop.querySelector('.back-to-top__progress')?.style.setProperty('stroke-dashoffset', String(125.664 * (1 - progress / 100)));
        backToTop.setAttribute('aria-label', `${backToTop.dataset.label}, ${Math.round(progress)}%`);
        scrollFrame = null;
    }

    window.addEventListener('scroll', () => {
        if (scrollFrame === null) scrollFrame = window.requestAnimationFrame(updateBackToTop);
    }, { passive: true });

    window.addEventListener('resize', () => {
        if (scrollFrame === null) scrollFrame = window.requestAnimationFrame(updateBackToTop);
    }, { passive: true });

    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
    });

    updateBackToTop();
}

const header = document.querySelector('.site-header');
const nav = header?.querySelector('.site-navigation');
const languageSelector = header?.querySelector('details.language-selector');

if (header) {
    const topbar = header.querySelector('.site-topbar');
    const anchors = [...header.querySelectorAll('[data-nav-anchor]')];
    const pageLinks = header.querySelectorAll('[data-current-page]');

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

    syncCurrentLink();
    window.addEventListener('hashchange', syncCurrentLink);

    function syncHeaderHeight() {
        const topbarHeight = topbar.getBoundingClientRect().height;
        const headerHeight = header.getBoundingClientRect().height;
        header.style.setProperty('--site-topbar-height', `${topbarHeight}px`);
        document.documentElement.style.setProperty('--site-header-height', `${headerHeight - topbarHeight}px`);
    }

    syncHeaderHeight();
    header.classList.add('site-header--interactive');

    const headerObserver = new ResizeObserver(syncHeaderHeight);
    headerObserver.observe(header);
    headerObserver.observe(topbar);

    if (languageSelector) {
        new IntersectionObserver(([entry]) => {
            if (entry.intersectionRatio < .01 && !languageSelector.matches(':has(:focus-visible)')) {
                languageSelector.open = false;
            }
        }, { threshold: .01 }).observe(topbar);
    }
}

if (languageSelector) {
    document.addEventListener('click', event => {
        if (!languageSelector.contains(event.target)) languageSelector.open = false;
    });

    languageSelector.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || !languageSelector.open) return;

        languageSelector.open = false;
        languageSelector.querySelector('summary').focus();
        event.preventDefault();
        event.stopPropagation();
    });
}

if (nav) {
    const breakpoint = window.matchMedia('(min-width: 64rem)');
    const toggle = header.querySelector('[data-nav-toggle]');
    const disclosures = [...nav.querySelectorAll('[data-nav-disclosure]')];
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

    for (const button of disclosures) {
        setDisclosure(button, false);
        button.hidden = false;

        button.addEventListener('click', () => {
            const wasOpen = openDisclosure === button;
            closeDisclosure();
            if (!wasOpen) setDisclosure(button, true);
        });
    }

    toggle.hidden = false;
    setMobileMenu(false);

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

    header.addEventListener('click', event => {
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

    window.addEventListener('resize', alignSubmenu);
}
