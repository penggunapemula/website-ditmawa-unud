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
import journeys from './features/flowchart';
import operator from './features/operator';
import trees from './features/tree';
import konstelasi from './features/konstelasi';
import lingkar from './features/lingkar';

[...ui, filters, charts, calendars, organization, gallery, saved, guides, chat, journeys, operator, trees, konstelasi, lingkar].forEach((start) => start());
