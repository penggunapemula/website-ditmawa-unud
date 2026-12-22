// Menampilkan/menyembunyikan pilihan anggota untuk prestasi kelompok.
const toggle = document.getElementById('is-group-toggle');
const block = document.getElementById('member-block');
if (toggle && block) {
    const sync = () => block.classList.toggle('hidden', !toggle.checked);
    toggle.addEventListener('change', sync);
    sync();
}
