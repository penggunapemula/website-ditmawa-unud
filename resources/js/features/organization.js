import { $, $$, on } from '../lib';

export default function organization() {
    const box = $('[data-org]');
    const tree = box && $('[data-org-tree]', box);
    if (!tree) return;
    let zoom = 1;

    on('click', '[data-zoom]', (_, button) => {
        zoom = Math.max(0.5, Math.min(1.6, zoom + Number(button.dataset.zoom)));
        tree.style.zoom = zoom;
    });
    on('click', '.org-toggle', (_, button) => {
        const closed = button.closest('li').classList.toggle('is-closed');
        button.setAttribute('aria-expanded', String(!closed));
    });
    $('[data-org-search]', box).addEventListener('input', (event) => {
        const term = event.target.value.trim().toLowerCase();
        let first;
        $$('.org-card', tree).forEach((card) => {
            const match = term.length > 1 && card.textContent.toLowerCase().includes(term);
            card.classList.toggle('is-match', match);
            if (!match) return;
            first ??= card;
            for (let node = card.closest('li'); node; node = node.parentElement.closest('li')) node.classList.remove('is-closed');
        });
        first?.scrollIntoView({ block: 'nearest', inline: 'center' });
    });
    on('click', '[data-person]', (_, card) => {
        const person = JSON.parse(card.dataset.person);
        const dialog = document.getElementById('org-modal');
        const photo = $('[data-org-photo]', dialog);
        photo.hidden = !person.photo;
        if (person.photo) photo.src = person.photo;
        $('[data-org-name]', dialog).textContent = person.name;
        $('[data-org-title]', dialog).textContent = person.title;
        $('[data-org-desc]', dialog).textContent = person.desc ?? '';
        $('[data-org-contact]', dialog).textContent = person.contact;
        dialog.showModal();
    });
}
