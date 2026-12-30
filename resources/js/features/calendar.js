import { $, $$ } from '../lib';

const pad = (value) => String(value).padStart(2, '0');
const key = (year, month, day) => `${year}-${pad(month + 1)}-${pad(day)}`;

export default function calendars() {
    $$('[data-calendar]').forEach((box) => {
        const events = JSON.parse(box.dataset.events || '[]');
        const grid = $('[data-cal-grid]', box);
        const detail = $('[data-cal-detail]', box);
        const now = new Date();
        const today = key(now.getFullYear(), now.getMonth(), now.getDate());
        let [year, month] = box.dataset.month.split('-').map(Number);
        month -= 1;

        const label = (date) => new Date(`${date}T00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'long' });
        const showDay = (date, list) => {
            detail.replaceChildren(...list.map((event) => {
                const link = document.createElement('a');
                link.href = `?bulan=${event.date.slice(0, 7)}#agenda-${event.id}`;
                link.textContent = `${event.time} WITA · ${event.title}${event.place ? ` · ${event.place}` : ''}`;
                return link;
            }));
        };

        const render = () => {
            $('[data-cal-title]', box).textContent = new Date(year, month).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
            grid.replaceChildren(...['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'].map((name) => Object.assign(document.createElement('b'), { textContent: name })));
            const offset = (new Date(year, month, 1).getDay() + 6) % 7;
            for (let i = 0; i < offset; i++) grid.append(document.createElement('span'));
            const days = new Date(year, month + 1, 0).getDate();
            for (let day = 1; day <= days; day++) {
                const date = key(year, month, day);
                const list = events.filter((event) => date >= event.date && date <= event.end);
                const button = Object.assign(document.createElement('button'), { type: 'button', textContent: day });
                button.setAttribute('aria-label', `${day}, ${list.length} kegiatan`);
                button.classList.toggle('has-event', list.length > 0);
                button.classList.toggle('is-today', date === today);
                button.disabled = !list.length;
                button.addEventListener('click', () => {
                    $$('button', grid).forEach((other) => other.removeAttribute('aria-pressed'));
                    button.setAttribute('aria-pressed', 'true');
                    showDay(date, list);
                    box.parentElement.dispatchEvent(new CustomEvent('datepick', { detail: { ids: list.map((event) => event.id), label: label(date) } }));
                });
                grid.append(button);
            }
            detail.innerHTML = '<p class="muted">Pilih tanggal yang menyala.</p>';
        };

        $$('[data-cal]', box).forEach((button) => button.addEventListener('click', () => {
            const next = new Date(year, month + Number(button.dataset.cal));
            year = next.getFullYear();
            month = next.getMonth();
            render();
            grid.classList.remove('from-left', 'from-right');
            void grid.offsetWidth;
            grid.classList.add(Number(button.dataset.cal) > 0 ? 'from-right' : 'from-left');
        }));
        render();

        const jump = Object.assign(document.createElement('button'), { type: 'button', className: 'btn btn-ghost', textContent: 'Hari ini' });
        const row = Object.assign(document.createElement('div'), { className: 'cal-today' });
        row.append(jump);
        grid.after(row);
        jump.addEventListener('click', () => {
            [year, month] = [now.getFullYear(), now.getMonth()];
            render();
            const list = events.filter((event) => today >= event.date && today <= event.end);
            const day = $('.is-today', grid);
            if (list.length) {
                day.click();
                return;
            }
            detail.innerHTML = '<p class="muted">Tidak ada kegiatan hari ini.</p>';
            box.parentElement.dispatchEvent(new CustomEvent('dateclear'));
        });
    });
}
