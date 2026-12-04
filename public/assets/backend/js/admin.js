const sidebar = document.querySelector('#admin-sidebar');
const toggle = document.querySelector('[data-sidebar-toggle]');
const close = document.querySelector('[data-sidebar-close]');
const overlay = document.querySelector('[data-sidebar-overlay]');
const main = document.querySelector('[data-admin-main]');
const account = document.querySelector('[data-account-menu]');
const mobile = window.matchMedia('(max-width: 1023px)');

function setSidebar(open, restoreFocus = false) {
    const expanded = mobile.matches && open;

    sidebar.classList.toggle('open', expanded);
    sidebar.inert = mobile.matches && !expanded;
    main.inert = expanded;
    overlay.hidden = !expanded;
    toggle.setAttribute('aria-expanded', String(expanded));

    if (expanded) {
        sidebar.setAttribute('role', 'dialog');
        sidebar.setAttribute('aria-modal', 'true');
        close.focus();
    } else {
        sidebar.removeAttribute('role');
        sidebar.removeAttribute('aria-modal');
        if (restoreFocus && mobile.matches) toggle.focus();
    }
}

toggle.addEventListener('click', () => setSidebar(true));
close.addEventListener('click', () => setSidebar(false, true));
overlay.addEventListener('click', () => setSidebar(false, true));
mobile.addEventListener('change', () => {
    const focusWasInSidebar = sidebar.contains(document.activeElement);
    setSidebar(false, focusWasInSidebar);
});
setSidebar(false);

document.addEventListener('click', (event) => {
    if (!account.contains(event.target)) account.open = false;
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && sidebar.classList.contains('open')) {
        setSidebar(false, true);
    } else if (event.key === 'Escape' && account.open) {
        account.open = false;
        account.querySelector('summary').focus();
    } else if (event.key === 'Tab' && sidebar.classList.contains('open')) {
        const focusable = [...sidebar.querySelectorAll('a[href], button')];
        const first = focusable.at(0);
        const last = focusable.at(-1);

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    }
});
