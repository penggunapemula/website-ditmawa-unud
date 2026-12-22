import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

/**
 * Entri aset.
 * - app.css  : seluruh gaya (base, layout, komponen, halaman, dan gaya tiap modul) dalam satu bundel.
 * - app.js   : perilaku global kerangka aplikasi.
 * - <Modul>/Resources/js/*.js : skrip khusus modul, dimuat hanya oleh halaman yang memerlukannya.
 */
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/pages/account.css',
                'resources/css/pages/admin.css',
                'resources/css/pages/chat.css',
                'resources/css/pages/dashboard.css',
                'resources/css/pages/dekanat.css',
                'resources/css/pages/documents.css',
                'resources/css/pages/dosen.css',
                'resources/css/pages/guidance.css',
                'resources/css/pages/login.css',
                'resources/css/pages/notification.css',
                'resources/css/pages/pkm.css',
                'resources/css/pages/prestasi.css',
                'resources/css/pages/profile.css',
                'resources/css/pages/prodi.css',
                'resources/css/pages/public.css',
                'resources/css/pages/reports.css',
                'resources/css/pages/search.css',
                'resources/css/pages/surat-create.css',
                'resources/css/pages/surat-detail.css',
                'resources/css/pages/surat-index.css',
                'resources/css/pages/surat-verification.css',
                'resources/js/pages/sign.js',
                'resources/js/pages/surat-create.js',
                'resources/js/pages/surat-detail.js',
                'resources/js/modules/chat.js',
                'resources/js/modules/echo.js',
                'resources/js/modules/pkm.js',
                'resources/js/modules/prestasi.js',
                'app/Modules/Chat/Resources/js/chat.js',
                'app/Modules/PKM/Resources/js/pkm.js',
                'app/Modules/Prestasi/Resources/js/prestasi.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
