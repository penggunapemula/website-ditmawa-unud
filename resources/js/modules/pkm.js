// Form tim PKM: dosen pembimbing menyesuaikan skema (hanya dosen fakultas yang sama & menangani skema tersebut).
const form = document.getElementById('pkm-team-form');
if (form) {
    const data = JSON.parse(document.getElementById('lecturers-by-scheme')?.textContent || '{}');
    const oldSupervisor = JSON.parse(document.getElementById('old-supervisor')?.textContent || 'null');
    const scheme = document.getElementById('scheme-select');
    const select = document.getElementById('supervisor_id');
    const cards = document.getElementById('supervisor-cards');
    const hint = document.getElementById('supervisor-hint');
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const render = () => {
        const list = data[scheme.value] || [];
        select.innerHTML = '';
        cards.innerHTML = '';
        if (!scheme.value) {
            select.disabled = true;
            select.innerHTML = '<option value="">Pilih skema terlebih dahulu</option>';
            return;
        }
        if (list.length === 0) {
            select.disabled = true;
            select.innerHTML = '<option value="">Belum ada dosen untuk skema ini di fakultas Anda</option>';
            hint.textContent = 'Belum ada dosen yang ditetapkan membimbing skema ini di fakultas Anda. Hubungi admin Kemahasiswaan.';
            return;
        }
        select.disabled = false;
        select.innerHTML = '<option value="">— Pilih dosen pembimbing —</option>' + list.map((l) => `<option value="${l.id}" ${String(l.id) === String(oldSupervisor) ? 'selected' : ''}>${esc(l.name)}</option>`).join('');
        cards.innerHTML = list.map((l) => `<button type="button" class="scheme-card" data-pick="${l.id}" style="text-align:left;cursor:pointer"><h3>${esc(l.name)}</h3><p>${l.nidn ? 'NIDN ' + esc(l.nidn) : ''}</p><p>${esc(l.expertise || 'Bidang keahlian belum diisi')}</p></button>`).join('');
        hint.textContent = `${list.length} dosen tersedia untuk skema ini.`;
    };
    scheme.addEventListener('change', render);
    cards.addEventListener('click', (e) => { const b = e.target.closest('[data-pick]'); if (b) { select.value = b.dataset.pick; } });
    render();

    // Peringatan jumlah anggota (validasi final tetap di server).
    form.addEventListener('submit', (e) => {
        const option = scheme.querySelector('option:checked');
        const m = option?.textContent.match(/\((\d+)-(\d+) orang\)/);
        if (!m) return;
        const total = form.querySelectorAll('select[name="member_ids[]"] option:checked').length + 1;
        if ((total < +m[1] || total > +m[2]) && !confirm(`Skema ini membutuhkan ${m[1]}-${m[2]} anggota (termasuk ketua), Anda memilih ${total}. Lanjutkan?`)) e.preventDefault();
    });
}
