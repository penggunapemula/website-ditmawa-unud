import { $, $$, on, postJson, reducedMotion, store, toast } from '../lib';

function sidebar() {
    const side = $('#sidebar');
    if (!side) return;
    const shell = side.closest('.shell');
    on('click', '[data-sidebar-open]', () => {
        side.classList.add('is-open');
        $('[data-menu-search]', side).focus();
    });
    on('click', '[data-sidebar-close]', () => side.classList.remove('is-open'));
    document.addEventListener('keydown', (event) => event.key === 'Escape' && side.classList.remove('is-open'));
    /* Hanya kelompok berisi halaman aktif yang terbuka; mode ringkas butuh semua ikon. */
    const groups = $$('details[data-group]', side);
    const initial = groups.map((group) => group.open);
    const openActive = () => groups.forEach((group, i) => { group.open = shell.classList.contains('is-compact') || initial[i]; });
    shell.classList.toggle('is-compact', store.get('sidebar-compact', false));
    openActive();
    on('click', '[data-sidebar-compact]', () => {
        store.set('sidebar-compact', shell.classList.toggle('is-compact'));
        openActive();
    });

    $('[data-menu-search]', side).addEventListener('input', (event) => {
        const term = event.target.value.trim().toLowerCase();
        $$('details[data-group]', side).forEach((group) => {
            $$('[data-menu-item]', group).forEach((item) => { item.hidden = !item.textContent.toLowerCase().includes(term); });
            group.hidden = term !== '' && !$('[data-menu-item]:not([hidden])', group);
            if (term) group.open = true;
        });
        if (!term) openActive();
    });
}

function confirmations() {
    const dialog = $('#confirm');
    if (!dialog) return;
    let pending;
    on('submit', 'form[data-confirm]', (event, form) => {
        if (form === pending) return;
        event.preventDefault();
        const picked = form.id === 'bulk' ? $$('[form="bulk"]:checked').length : null;
        if (picked === 0) return toast('Pilih minimal satu data.', true);
        $('[data-confirm-text]', dialog).textContent = picked ? `${form.dataset.confirm} (${picked} data)` : form.dataset.confirm;
        $('[data-confirm-yes]', dialog).onclick = () => {
            pending = form;
            dialog.close();
            form.requestSubmit();
        };
        dialog.showModal();
    });
}

/* Butir meluncur ke posisi baru, bukan melompat. */
function slide(parent, move) {
    const before = new Map([...parent.children].map((child) => [child, child.getBoundingClientRect().top]));
    move();
    if (reducedMotion()) return;
    before.forEach((top, child) => {
        const delta = top - child.getBoundingClientRect().top;
        if (delta) child.animate([{ transform: `translateY(${delta}px)` }, { transform: 'none' }], { duration: 220, easing: 'ease-out' });
    });
}

function dragList(container, itemSelector, onDrop) {
    let dragged;
    container.addEventListener('dragstart', (event) => {
        dragged = event.target.closest(itemSelector);
        dragged?.classList.add('is-dragging');
        event.dataTransfer?.setData('text/plain', '');
    });
    container.addEventListener('dragover', (event) => {
        const over = event.target.closest(itemSelector);
        if (!dragged || !over || over === dragged || over.parentElement !== dragged.parentElement) return;
        event.preventDefault();
        const box = over.getBoundingClientRect();
        slide(over.parentElement, () => over[event.clientY < box.top + box.height / 2 ? 'before' : 'after'](dragged));
    });
    container.addEventListener('dragend', () => {
        if (!dragged) return;
        dragged.classList.remove('is-dragging');
        dragged = null;
        onDrop();
    });
    /* Alternatif papan ketik: Alt + panah memindahkan butir yang sedang difokuskan. */
    container.addEventListener('keydown', (event) => {
        const item = event.target.closest(itemSelector);
        if (!item || !event.altKey || !['ArrowUp', 'ArrowDown'].includes(event.key)) return;
        event.preventDefault();
        const focused = document.activeElement;
        const other = event.key === 'ArrowUp' ? item.previousElementSibling : item.nextElementSibling;
        if (!other?.matches(itemSelector)) return;
        slide(item.parentElement, () => other[event.key === 'ArrowUp' ? 'before' : 'after'](item));
        focused.focus();
        onDrop();
    });
}

function sorting() {
    $$('[data-sortable]').forEach((body) => dragList(body, 'tr', async () => {
        const response = await postJson(body.dataset.sortable, { ids: $$('tr', body).map((row) => Number(row.dataset.id)) }).catch(() => null);
        toast(response?.ok ? 'Urutan disimpan.' : 'Urutan gagal disimpan.', !response?.ok);
    }));
    $$('[data-sortable-fields]').forEach((list) => dragList(list, 'li', () => {
        $$('[data-order]', list).forEach((input, i) => { input.value = i + 1; });
        list.dispatchEvent(new Event('change', { bubbles: true }));
    }));
}

function uploads() {
    const check = (input) => {
        const max = Number(input.dataset.max);
        const tooBig = max && [...input.files].find((file) => file.size > max);
        if (tooBig) {
            toast(`${tooBig.name} melebihi ${Math.round(max / 1048576)} MB.`, true);
            input.value = '';
            return false;
        }
        return true;
    };
    on('change', 'input[type="file"][data-max]', (_, input) => {
        if (!check(input)) return;
        const preview = $('[data-preview]', input.closest('[data-dropzone]') ?? input.parentElement);
        if (preview && input.files[0]) {
            preview.src = URL.createObjectURL(input.files[0]);
            preview.hidden = false;
        }
    });
    $$('[data-dropzone]').forEach((zone) => {
        const input = $('input[type="file"]', zone);
        ['dragenter', 'dragover'].forEach((type) => zone.addEventListener(type, (event) => {
            event.preventDefault();
            zone.classList.add('is-over');
        }));
        ['dragleave', 'drop'].forEach((type) => zone.addEventListener(type, () => zone.classList.remove('is-over')));
        zone.addEventListener('drop', (event) => {
            event.preventDefault();
            if (!event.dataTransfer.files.length) return;
            input.files = event.dataTransfer.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
}

/* Berkas yang baru dipilih bisa dilihat sebelum disimpan; PDF tampil langsung di bawah area unggah. */
function filePreview() {
    on('change', 'input[type="file"][data-file-preview]', (_, input) => {
        const field = input.closest('.field');
        const old = $('.file-preview', field);
        if (old) {
            URL.revokeObjectURL($('a', old)?.href);
            old.remove();
        }
        const file = input.files[0];
        if (!file) return;
        const box = document.createElement('div');
        box.className = 'file-preview';
        const url = URL.createObjectURL(file);
        const link = Object.assign(document.createElement('a'), { href: url, target: '_blank', rel: 'noopener', textContent: `Buka ${file.name}` });
        box.append(link);
        if (file.type === 'application/pdf') {
            box.append(Object.assign(document.createElement('iframe'), { className: 'doc-preview', src: url, title: `Pratinjau ${file.name}` }));
        } else {
            link.download = file.name;
            box.append(Object.assign(document.createElement('small'), { textContent: 'Jenis berkas ini tidak bisa ditampilkan di peramban.' }));
        }
        field.append(box);
    });
}

function editing() {
    on('click', '[data-repeater-add]', (_, button) => {
        const box = button.closest('[data-repeater]');
        const html = $('template', box).innerHTML.replaceAll('__i__', Date.now());
        $('ol', box).insertAdjacentHTML('beforeend', html);
        $('ol', box).lastElementChild.querySelector('input').focus();
    });
    on('click', '[data-repeater-remove]', (_, button) => button.closest('li').remove());
    on('change', '[data-check-all]', (_, all) => $$('[name="ids[]"]').forEach((box) => { box.checked = all.checked; }));

    let dirty = false;
    on('input', '[data-dirty]', () => { dirty = true; });
    on('change', '[data-dirty]', () => { dirty = true; });
    addEventListener('submit', (event) => {
        if (!event.defaultPrevented && event.submitter?.formTarget !== '_blank') dirty = false;
    });
    addEventListener('beforeunload', (event) => {
        if (dirty) event.preventDefault();
    });

    on('click', '[data-settings-preview]', (_, button) => {
        const form = button.closest('form');
        const list = $('[data-preview-list]');
        list.replaceChildren(...$$('input:not([type="hidden"]), textarea, select', form).map((field) => {
            const row = document.createElement('div');
            row.append(
                Object.assign(document.createElement('dt'), { textContent: $(`label[for="${field.id}"]`, form)?.textContent ?? field.name }),
                Object.assign(document.createElement('dd'), { textContent: field.type === 'file' ? (field.files[0]?.name ?? 'Tidak diganti') : field.value || 'Kosong' }),
            );
            return row;
        }));
        document.getElementById('settings-preview').showModal();
    });
}

/* Pratinjau banner mengikuti isian sebelum disimpan. */
function bannerPreview() {
    const box = $('[data-banner-preview]');
    if (!box) return;
    const form = box.closest('form');
    const value = (name) => form.elements[name]?.value ?? '';
    const update = () => {
        $$('[data-bind="title"]', box).forEach((el) => { el.textContent = value('title') || 'Judul banner'; });
        $$('[data-bind="subtitle"]', box).forEach((el) => { el.textContent = value('subtitle'); });
        $$('[data-bind="button_text"]', box).forEach((el) => {
            el.textContent = value('button_text') || 'Buka informasi';
            el.hidden = !value('button_url');
        });
    };
    form.addEventListener('input', update);
    form.addEventListener('change', (event) => {
        const file = event.target.name === 'image' && event.target.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        $$('.banner', box).forEach((banner) => {
            banner.classList.add('has-image');
            Object.assign($('img', banner), { src: url, hidden: false });
        });
    });
    update();
}

export default function operator() {
    bannerPreview();
    sidebar();
    confirmations();
    sorting();
    uploads();
    filePreview();
    editing();
}
