// Halaman tanda tangan: konfirmasi bertahap sebelum persetujuan elektronik dijalankan.
const form = document.getElementById('sign-form');
if (form) {
    const dialog = document.getElementById('sign-confirm');
    const check = form.querySelector('input[name="confirm"]');
    const open = document.getElementById('sign-open');
    const pw = form.querySelector('input[name="password"]');
    const go = document.getElementById('sign-go');

    const sync = () => { open.disabled = !check.checked; };
    check.addEventListener('change', sync);
    sync();

    open.addEventListener('click', () => { dialog.showModal(); pw.focus(); });
    pw.addEventListener('input', () => { go.disabled = pw.value.length === 0; });
    go.disabled = true;
}
