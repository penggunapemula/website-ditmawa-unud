import { $, $$, on } from '../lib';

function message(field) {
    if (field.validity.valueMissing) return 'Bagian ini wajib diisi.';
    if (field.validity.typeMismatch) return 'Format belum sesuai.';
    if (field.validity.tooShort) return `Minimal ${field.minLength} karakter.`;
    return field.validationMessage;
}

function validate(field) {
    if (!field.willValidate || !field.id) return;
    let note = document.getElementById(`${field.id}-live`);
    const valid = field.validity.valid;
    field.setAttribute('aria-invalid', String(!valid));
    if (valid) return note?.remove();
    if (!note) {
        note = document.createElement('p');
        note.id = `${field.id}-live`;
        note.className = 'field-error';
        field.after(note);
    }
    note.textContent = message(field);
}

export default function forms() {
    on('click', '[data-toggle-password]', (_, button) => {
        const input = document.getElementById(button.dataset.togglePassword);
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
        button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
    const caps = $('[data-caps-warning]');
    ['keydown', 'keyup'].forEach((type) => on(type, '[data-caps]', (event) => {
        if (caps && event.getModifierState) caps.hidden = !event.getModifierState('CapsLock');
    }));

    $$('[data-live-validate]').forEach((form) => {
        form.addEventListener('focusout', (event) => event.target.value !== undefined && validate(event.target));
        form.addEventListener('input', (event) => event.target.hasAttribute('aria-invalid') && validate(event.target));
    });
    $$('[data-counter]').forEach((counter) => {
        const field = document.getElementById(counter.dataset.counter);
        if (!field) return;
        const update = () => { counter.textContent = `${field.value.length} dari ${field.maxLength} karakter, minimal ${field.minLength}.`; };
        field.addEventListener('input', update);
        update();
    });

    on('change', '[data-autosubmit] select', (_, select) => select.form.requestSubmit());

    /* Didaftarkan di window agar berjalan setelah konfirmasi yang membatalkan submit. */
    addEventListener('submit', (event) => {
        const form = event.target;
        if (event.defaultPrevented || !form.matches('[data-busy]') || event.submitter?.formTarget === '_blank') return;
        const button = event.submitter ?? $('button:not([type="button"])', form);
        setTimeout(() => {
            button?.classList.add('is-busy');
            button?.setAttribute('disabled', '');
        });
    });
    addEventListener('pageshow', () => $$('.is-busy').forEach((button) => {
        button.classList.remove('is-busy');
        button.removeAttribute('disabled');
    }));
}
