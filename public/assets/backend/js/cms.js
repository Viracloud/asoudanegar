const settingsTabs = document.querySelector('[data-settings-tabs]');

if (settingsTabs) {
    const list = settingsTabs.querySelector('[data-tab-list]');
    const tabs = [...list.querySelectorAll('button')];
    const panels = tabs.map(tab => document.getElementById(tab.getAttribute('aria-controls')));

    function showTab(index) {
        tabs.forEach((tab, position) => {
            const selected = position === index;
            tab.setAttribute('aria-selected', String(selected));
            tab.tabIndex = selected ? 0 : -1;
            panels[position].hidden = !selected;
        });
    }

    list.setAttribute('role', 'tablist');
    tabs.forEach((tab, index) => {
        tab.setAttribute('role', 'tab');
        panels[index].setAttribute('role', 'tabpanel');
        panels[index].setAttribute('aria-labelledby', tab.id);
        tab.addEventListener('click', () => showTab(index));
        tab.addEventListener('keydown', event => {
            const direction = document.documentElement.dir === 'rtl' ? -1 : 1;
            const targets = {
                ArrowLeft: index - direction,
                ArrowRight: index + direction,
                Home: 0,
                End: tabs.length - 1,
            };
            if (!Object.hasOwn(targets, event.key)) return;

            event.preventDefault();
            const next = (targets[event.key] + tabs.length) % tabs.length;
            showTab(next);
            tabs[next].focus();
        });
    });
    const invalid = panels.findIndex(panel => panel.querySelector('.is-invalid'));
    showTab(invalid < 0 ? 0 : invalid);
    list.hidden = false;

    settingsTabs.addEventListener('invalid', event => {
        const index = panels.findIndex(panel => panel.contains(event.target));
        if (index >= 0 && panels[index].hidden) showTab(index);
    }, true);
}

document.querySelectorAll('[data-media-picker]').forEach(picker => {
    const select = picker.querySelector('select');
    const preview = picker.querySelector('img');
    function updatePreview() {
        const url = select.selectedOptions[0]?.dataset.preview;
        preview.hidden = !url;
        if (url) preview.src = url;
        else preview.removeAttribute('src');
    }
    select.addEventListener('change', updatePreview);
    updatePreview();
});
