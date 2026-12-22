// Formulir pengajuan surat dinamis: menampilkan persyaratan, formulir tambahan, dan dokumen sesuai jenis surat.
const dataEl = document.getElementById('letter-types-data');
if (dataEl) {
    const types = JSON.parse(dataEl.textContent);
    const select = document.getElementById('letter_type_id');
    const panel = document.getElementById('type-panel');
    const extra = document.getElementById('extra-fields');
    const docs = document.getElementById('doc-fields');
    const dest = document.getElementById('addressed_to');
    const steps = document.getElementById('type-steps');
    const submit = document.getElementById('submit-btn');
    const old = JSON.parse(document.getElementById('old-input')?.textContent || '{}');

    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const fieldHtml = (f) => {
        const id = `form_${f.key}`;
        const val = esc(old.form?.[f.key] ?? '');
        const req = f.required ? '<span class="req">*</span>' : '';
        let control;
        if (f.type === 'textarea') control = `<textarea class="textarea" id="${id}" name="form[${f.key}]" ${f.required ? 'required' : ''}>${val}</textarea>`;
        else if (f.type === 'select') control = `<select class="select" id="${id}" name="form[${f.key}]" ${f.required ? 'required' : ''}><option value="">— Pilih —</option>${(f.options || []).map((o) => `<option ${o === old.form?.[f.key] ? 'selected' : ''}>${esc(o)}</option>`).join('')}</select>`;
        else control = `<input class="input" id="${id}" type="${f.type === 'date' ? 'date' : f.type === 'number' ? 'number' : 'text'}" name="form[${f.key}]" value="${val}" ${f.required ? 'required' : ''}>`;
        return `<div class="field"><label class="field-label" for="${id}">${esc(f.label)}${req}</label>${control}</div>`;
    };

    const docHtml = (d) => `
        <div class="field">
            <label class="field-label">${esc(d.label)}${d.required ? '<span class="req">*</span>' : ' <span class="muted">(opsional)</span>'}</label>
            <label class="dropzone"><input type="file" name="documents[${d.key}]" accept=".pdf,.jpg,.jpeg,.png" ${d.required ? 'required' : ''}>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4M7 9l5-5 5 5M4 20h16"/></svg>
                <span class="dropzone-text"><strong data-file-name>Pilih berkas</strong>PDF, JPG, atau PNG · maks. 5 MB</span></label>
        </div>`;

    const render = () => {
        const t = types[select.value];
        panel.hidden = !t;
        submit.disabled = !t;
        if (!t) { extra.innerHTML = docs.innerHTML = steps.innerHTML = ''; return; }
        document.getElementById('type-desc').textContent = t.description || '';
        document.getElementById('type-req').textContent = t.requirements || 'Tidak ada persyaratan khusus.';
        steps.innerHTML = t.steps.map((s, i) => `<li><span>${i + 1}</span>${esc(s)}</li>`).join('');
        extra.innerHTML = t.fields.map(fieldHtml).join('');
        docs.innerHTML = t.documents.length ? t.documents.map(docHtml).join('') : '<p class="muted" style="font-size:.85rem">Jenis surat ini tidak memerlukan dokumen unggahan.</p>';
        if (!dest.value && t.destination) dest.value = t.destination;
        docs.querySelectorAll('.dropzone input').forEach((input) => input.addEventListener('change', () => {
            const zone = input.closest('.dropzone');
            zone.classList.toggle('has-file', Boolean(input.files[0]));
            if (input.files[0]) zone.querySelector('[data-file-name]').textContent = input.files[0].name;
        }));
    };
    select.addEventListener('change', render);
    render();
}
