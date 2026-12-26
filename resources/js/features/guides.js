import { $, $$, on, store } from '../lib';

function checklists() {
    $$('[data-checklist]').forEach((box) => {
        const name = `check-${box.dataset.checklist}`;
        const done = new Set(store.get(name, []));
        const inputs = $$('input[type="checkbox"]', box);
        const count = () => { const out = $('[data-check-count]', box); if (out) out.textContent = inputs.filter((i) => i.checked).length; };
        inputs.forEach((input) => {
            input.checked = done.has(input.value);
            input.addEventListener('change', () => {
                store.set(name, inputs.filter((i) => i.checked).map((i) => i.value));
                count();
            });
        });
        count();
    });
}

/* Pencari layanan: aturan sederhana dari tiga jawaban, tanpa layanan luar. */
function finder() {
    const box = $('[data-finder]');
    if (!box) return;
    const rules = JSON.parse(box.dataset.finder);
    const result = $('[data-finder-result]', box);
    on('change', '[data-finder] input[type="radio"]', () => {
        const answer = (name) => $(`input[name="${name}"]:checked`, box)?.value;
        const rule = rules[answer('need')];
        result.hidden = !rule;
        if (!rule) return;
        const [, services, links, scholarships] = rule;
        $$('[data-rec]', result).forEach((item) => {
            const show = {
                service: services.includes(item.dataset.category),
                link: links.includes(item.dataset.category),
                scholarship: scholarships,
                team: answer('team') === 'tim',
                new: answer('new') === 'ya',
            }[item.dataset.rec];
            item.hidden = !show;
        });
    });
}

export default function guides() {
    checklists();
    finder();
}
