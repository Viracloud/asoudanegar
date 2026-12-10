const sidebar = document.querySelector('#admin-sidebar');
const wrapper = document.querySelector('.admin-wrapper');
const mobileToggle = document.querySelector('[data-sidebar-open]');
const collapseToggle = document.querySelector('[data-sidebar-collapse]');
const close = document.querySelector('[data-sidebar-close]');
const overlay = document.querySelector('[data-sidebar-overlay]');
const main = document.querySelector('[data-admin-main]');
const account = document.querySelector('[data-account-menu]');
const mobile = window.matchMedia('(max-width: 1023px)');
const collapsedStorageKey = 'asoudanegar.admin.sidebarCollapsed';

function storedDesktopExpanded() {
    try {
        return localStorage.getItem(collapsedStorageKey) !== 'true';
    } catch {
        return true;
    }
}

function setToggleState(expanded) {
    const desktopExpanded = !mobile.matches && expanded;

    collapseToggle.setAttribute('aria-expanded', String(desktopExpanded));
    collapseToggle.setAttribute('aria-label', desktopExpanded ? collapseToggle.dataset.closeLabel : collapseToggle.dataset.openLabel);
    mobileToggle.setAttribute('aria-expanded', String(mobile.matches && expanded));
}

function setSidebar(expanded, restoreFocus = false) {
    if (mobile.matches) {
        wrapper.classList.remove('sidebar-collapsed');
        sidebar.classList.toggle('open', expanded);
        sidebar.inert = !expanded;
        main.inert = expanded;
        overlay.hidden = !expanded;
        setToggleState(expanded);

        if (expanded) {
            sidebar.setAttribute('role', 'dialog');
            sidebar.setAttribute('aria-modal', 'true');
            close.focus();
        } else {
            sidebar.removeAttribute('role');
            sidebar.removeAttribute('aria-modal');
            if (restoreFocus) mobileToggle.focus();
        }

        return;
    }

    sidebar.classList.remove('open');
    wrapper.classList.toggle('sidebar-collapsed', !expanded);
    sidebar.inert = false;
    main.inert = false;
    overlay.hidden = true;
    sidebar.removeAttribute('role');
    sidebar.removeAttribute('aria-modal');
    setToggleState(expanded);

    try {
        localStorage.setItem(collapsedStorageKey, String(!expanded));
    } catch {
        // The sidebar remains usable when browser storage is unavailable.
    }

    if (restoreFocus) collapseToggle.focus();
}

mobileToggle.addEventListener('click', () => setSidebar(true));
collapseToggle.addEventListener('click', () => setSidebar(wrapper.classList.contains('sidebar-collapsed')));
close.addEventListener('click', () => setSidebar(false, true));
overlay.addEventListener('click', () => setSidebar(false, true));
mobile.addEventListener('change', () => {
    const focusWasInSidebar = sidebar.contains(document.activeElement);
    setSidebar(mobile.matches ? false : storedDesktopExpanded(), focusWasInSidebar);
});
setSidebar(mobile.matches ? false : storedDesktopExpanded());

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
