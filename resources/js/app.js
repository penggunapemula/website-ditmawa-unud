/* Setiap fitur aktif hanya bila atribut data-* miliknya ada di halaman. */
import ui from './ui';
import filters from './features/filters';
import charts from './features/charts';
import calendars from './features/calendar';
import organization from './features/organization';
import gallery from './features/gallery';
import saved from './features/saved';
import guides from './features/guides';
import chat from './features/chat';
import inbox from './features/inbox';
import pages from './features/pages';
import journeys from './features/flowchart';
import operator from './features/operator';
import trees from './features/tree';
import konstelasi from './features/konstelasi';
import lingkar from './features/lingkar';
import suggest from './features/suggest';
import moments from './features/moments';
import totop from './features/totop';

[...ui, filters, charts, calendars, organization, gallery, saved, guides, chat, inbox, pages, journeys, operator, trees, lingkar, suggest, moments, totop].forEach((start) => start());

/* Hiasan kanvas menunggu halaman selesai dimuat agar tidak menunda isi. */
const decorate = () => (window.requestIdleCallback ?? setTimeout)(konstelasi);
if (document.readyState === 'complete') decorate();
else addEventListener('load', decorate, { once: true });
