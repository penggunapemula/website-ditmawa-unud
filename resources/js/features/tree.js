/* Susunan bertingkat untuk menu website dan struktur organisasi. */
import { $, $$, postJson, toast } from '../lib';

const height = (item) => 1 + Math.max(0, ...$$(':scope > ul > li', item).map(height));

function level(item, root) {
    let depth = 0;
    for (let node = item; node && node !== root; node = node.parentElement) if (node.tagName === 'LI') depth++;
    return depth;
}

function arrange(root) {
    const max = Number(root.dataset.depth);
    let dragged;
    let target;
    let zone;

    const save = async () => {
        const items = $$('li', root).map((item) => ({ id: Number(item.dataset.id), parent_id: Number(item.parentElement.closest('li')?.dataset.id) || null }));
        const response = await postJson(root.dataset.tree, { items }).catch(() => null);
        toast(response?.ok ? 'Susunan disimpan.' : 'Susunan gagal disimpan. Muat ulang halaman.', !response?.ok);
    };
    const clear = () => $$('[data-zone]', root).forEach((row) => row.removeAttribute('data-zone'));
    const fits = (item, depth) => depth + height(item) - 1 <= max;

    root.addEventListener('dragstart', (event) => {
        dragged = event.target.closest('li');
        event.dataTransfer.setData('text/plain', '');
    });
    root.addEventListener('dragover', (event) => {
        const row = event.target.closest('.tree-row');
        target = null;
        clear();
        if (!row || !dragged || dragged.contains(row)) return;
        const item = row.parentElement;
        const box = row.getBoundingClientRect();
        const ratio = (event.clientY - box.top) / box.height;
        zone = ratio < 0.3 ? 'before' : ratio > 0.7 ? 'after' : 'inside';
        if (!fits(dragged, level(item, root) + (zone === 'inside' ? 1 : 0))) return;
        event.preventDefault();
        target = item;
        row.dataset.zone = zone;
    });
    root.addEventListener('drop', (event) => {
        event.preventDefault();
        if (!target) return;
        if (zone === 'inside') $(':scope > ul', target).append(dragged);
        else target[zone](dragged);
        save();
    });
    root.addEventListener('dragend', () => {
        dragged = null;
        clear();
    });
    root.addEventListener('keydown', (event) => {
        const row = event.target.closest('.tree-row');
        if (!row || !event.altKey) return;
        const item = row.parentElement;
        const above = item.previousElementSibling;
        const below = item.nextElementSibling;
        const parent = item.parentElement.closest('li');
        const moves = {
            ArrowUp: above && (() => above.before(item)),
            ArrowDown: below && (() => below.after(item)),
            ArrowRight: above && fits(item, level(above, root) + 1) && (() => $(':scope > ul', above).append(item)),
            ArrowLeft: parent && (() => parent.after(item)),
        };
        if (!(event.key in moves)) return;
        event.preventDefault();
        if (!moves[event.key]) return;
        moves[event.key]();
        row.focus();
        save();
    });
}

export default function trees() {
    $$('[data-tree]').forEach(arrange);
}
