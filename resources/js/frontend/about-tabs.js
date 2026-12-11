const section = document.querySelector('[data-about-tabs]');

if (section) {
    const list = section.querySelector('[data-about-tab-list]');
    const tabs = [...list.querySelectorAll('button')];
    const panels = tabs.map(tab => document.getElementById(tab.getAttribute('aria-controls')));

    function selectTab(index) {
        tabs.forEach((tab, position) => {
            const selected = position === index;
            tab.setAttribute('aria-selected', String(selected));
            tab.tabIndex = selected ? 0 : -1;
            panels[position].hidden = !selected;
        });
    }

    tabs.forEach((tab, index) => {
        const panel = panels[index];
        tab.setAttribute('role', 'tab');
        panel.setAttribute('role', 'tabpanel');
        panel.setAttribute('aria-labelledby', tab.id);
        panel.tabIndex = 0;
        panel.querySelector('.about-home__panel-heading').hidden = true;

        tab.addEventListener('click', () => selectTab(index));
        tab.addEventListener('keydown', event => {
            const direction = getComputedStyle(list).direction === 'rtl' ? -1 : 1;
            let next;

            switch (event.key) {
                case 'ArrowLeft': next = index - direction; break;
                case 'ArrowRight': next = index + direction; break;
                case 'Home': next = 0; break;
                case 'End': next = tabs.length - 1; break;
                default: return;
            }

            event.preventDefault();
            next = (next + tabs.length) % tabs.length;
            selectTab(next);
            tabs[next].focus();
        });
    });

    list.setAttribute('role', 'tablist');
    selectTab(0);
    list.hidden = false;
}
