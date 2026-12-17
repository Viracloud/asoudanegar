function initializeRichText(panel) {
    if (!window.tinymce || !panel) return;

    panel.querySelectorAll('textarea[data-rich-text]').forEach(textarea => {
        if (textarea.id && window.tinymce.get(textarea.id)) return;

        window.tinymce.init({
            selector: `#${CSS.escape(textarea.id)}`,
            height: 300,
            menubar: false,
            plugins: 'lists link image code table wordcount directionality',
            toolbar: 'undo redo | formatselect | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image table | code | ltr rtl | removeformat',
            block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4; Blockquote=blockquote; Preformatted=pre',
            content_style: `body { font-family: system-ui, -apple-system, sans-serif; font-size: 14px; direction: ${textarea.dir === 'rtl' ? 'rtl' : 'ltr'}; }`,
            directionality: textarea.dir === 'rtl' ? 'rtl' : 'ltr',
            branding: false,
            promotion: false,
            skin: 'oxide',
            statusbar: true,
            convert_urls: true,
            relative_urls: false,
            setup: editor => {
                editor.on('init', () => {
                    if (textarea.classList.contains('is-invalid')) {
                        editor.getContainer().classList.add('is-invalid');
                    }
                });
            },
        });
    });
}

document.querySelectorAll('[data-settings-tabs]').forEach(settingsTabs => {
    const list = settingsTabs.querySelector('[data-tab-list]');
    if (!list) return;
    const tabs = [...list.querySelectorAll('button')];
    const panels = tabs.map(tab => document.getElementById(tab.getAttribute('aria-controls')));

    function showTab(index) {
        tabs.forEach((tab, position) => {
            const selected = position === index;
            tab.setAttribute('aria-selected', String(selected));
            tab.tabIndex = selected ? 0 : -1;
            panels[position].hidden = !selected;
        });

        initializeRichText(panels[index]);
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
});

document.querySelectorAll('[data-quality-item-form]').forEach(form => {
    const type = form.elements.is_certificate;
    const certificate = form.querySelector('[data-quality-certificate]');

    function updateCertificateFields() {
        const isCertificate = type.value === '1';
        certificate.hidden = !isCertificate;
        certificate.disabled = !isCertificate;
    }

    type.addEventListener('change', updateCertificateFields);
    updateCertificateFields();
});

document.querySelectorAll('[data-image-upload]').forEach(upload => {
    const input = upload.querySelector('input[type="file"]');
    const previews = upload.querySelector('[data-upload-previews]');
    const existing = upload.querySelector('[data-existing-images]');
    const clear = upload.querySelector('[data-clear-upload]');
    let objectUrls = [];

    function updatePreviews() {
        objectUrls.forEach(url => URL.revokeObjectURL(url));
        objectUrls = [];
        previews.replaceChildren();

        const files = Array.from(input.files);
        files.forEach(file => {
            const figure = document.createElement('figure');
            figure.className = 'mb-2 mw-100 text-break';
            if (['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                const image = document.createElement('img');
                image.className = 'cms-picker-preview';
                image.alt = '';
                image.src = URL.createObjectURL(file);
                objectUrls.push(image.src);
                figure.append(image);
            }
            const caption = document.createElement('figcaption');
            caption.textContent = file.name;
            figure.append(caption);
            previews.append(figure);
        });

        clear.hidden = files.length === 0;
        existing.classList.toggle('d-none', !input.multiple && files.length > 0);
    }

    input.addEventListener('change', updatePreviews);
    clear.addEventListener('click', () => {
        input.value = '';
        updatePreviews();
        input.focus();
    });

    upload.addEventListener('dragover', event => {
        if (event.dataTransfer.types.includes('Files')) event.preventDefault();
    });
    upload.addEventListener('drop', event => {
        if (!event.dataTransfer.files.length) return;
        event.preventDefault();
        const selection = new DataTransfer();
        const files = Array.from(event.dataTransfer.files);
        (input.multiple ? files : files.slice(0, 1)).forEach(file => selection.items.add(file));
        input.files = selection.files;
        updatePreviews();
    });
    updatePreviews();
});

document.querySelectorAll('[data-about-tabs]').forEach(editor => {
    const list = editor.querySelector('[data-about-tab-list]');
    const tabs = [...(list?.querySelectorAll('button') ?? [])];
    const panels = tabs.map(tab => document.getElementById(tab.getAttribute('aria-controls')));
    if (!list || tabs.length === 0 || panels.some(panel => !panel)) return;

    function showTab(index) {
        tabs.forEach((tab, position) => {
            const selected = position === index;
            tab.setAttribute('aria-selected', String(selected));
            tab.tabIndex = selected ? 0 : -1;
            panels[position].hidden = !selected;
        });
    }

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

    const invalidPanel = panels.findIndex(panel => panel.querySelector('.is-invalid'));
    showTab(invalidPanel < 0 ? 0 : invalidPanel);
    list.hidden = false;
});

document.querySelectorAll('[data-cms-repeater]').forEach(repeater => {
    const list = repeater.querySelector('[data-repeater-list]');
    const template = repeater.querySelector('template[data-repeater-template]');
    const add = repeater.querySelector('[data-repeater-add]');
    const name = repeater.dataset.repeaterName;
    const id = repeater.dataset.repeaterId;
    const limit = Number(repeater.dataset.repeaterLimit);
    let next = Number(repeater.dataset.repeaterNext) || 0;
    if (!list || !template || !add || !name || !id || !Number.isInteger(limit)) return;

    function items() {
        return [...list.querySelectorAll('[data-repeater-item]')];
    }

    function synchronize() {
        const rows = items();
        rows.forEach((row, index) => {
            row.dataset.index = String(index);
            const position = row.querySelector('[data-item-number]');
            if (position) position.textContent = String(index + 1);
            row.querySelectorAll('[data-repeater-field]').forEach(field => {
                const key = field.dataset.repeaterField;
                const oldId = field.id;
                const newId = `${id}_${index}_${key}`;
                field.name = `${name}[${index}][${key}]`;
                if (oldId) {
                    row.querySelectorAll(`label[for="${CSS.escape(oldId)}"]`).forEach(label => {
                        label.htmlFor = newId;
                    });
                    field.id = newId;
                }
            });
            const up = row.querySelector('[data-repeater-up]');
            const down = row.querySelector('[data-repeater-down]');
            if (up) up.disabled = index === 0;
            if (down) down.disabled = index === rows.length - 1;
        });
        add.disabled = rows.length >= limit;
    }

    add.addEventListener('click', () => {
        if (items().length >= limit) return;
        const html = template.innerHTML.replaceAll('__INDEX__', String(next++));
        list.insertAdjacentHTML('beforeend', html);
        synchronize();
        list.querySelector('[data-repeater-item]:last-child [data-repeater-field]')?.focus();
    });

    repeater.addEventListener('click', event => {
        const button = event.target.closest('[data-repeater-up], [data-repeater-down], [data-repeater-remove]');
        if (!button) return;
        const row = button.closest('[data-repeater-item]');
        if (!row) return;

        if (button.matches('[data-repeater-remove]')) {
            const previous = row.previousElementSibling?.querySelector('[data-repeater-remove]');
            const nextRow = row.nextElementSibling;
            row.remove();
            synchronize();
            (previous ?? nextRow?.querySelector('[data-repeater-remove]') ?? add).focus();
            return;
        }

        if (button.matches('[data-repeater-up]') && row.previousElementSibling) {
            list.insertBefore(row, row.previousElementSibling);
        } else if (button.matches('[data-repeater-down]') && row.nextElementSibling) {
            list.insertBefore(row.nextElementSibling, row);
        }
        synchronize();
        button.focus();
    });

    synchronize();
});
