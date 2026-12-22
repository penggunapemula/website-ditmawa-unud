<?php

namespace Database\Seeders;

use App\Models\{Agenda, Banner, DirectorateDocument, ExternalLink, Gallery, News, NewsCategory, OrganizationalPosition, User, WebsiteSetting};
use App\Support\ActivityLogger;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Support\Str;

/** Konten CONTOH agar halaman tidak kosong. Ganti dengan data resmi sebelum dipakai. */
class KontenContohSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([DemoDataSeeder::class, KompetisiSeeder::class]);
        $admin = User::where('role', 'admin')->first();

        foreach (['vision' => '[Contoh] Mewujudkan mahasiswa unggul, mandiri, dan berbudaya.', 'mission' => "[Contoh] Membina prestasi mahasiswa.\nMemperkuat layanan kemahasiswaan.", 'address' => 'Kampus Bukit Jimbaran, Badung, Bali', 'contact_email' => 'kemahasiswaan@example.ac.id', 'contact_phone' => '0361-000000'] as $k => $v) {
            WebsiteSetting::firstOrCreate(['key' => $k], ['value' => $v]);
        }

        foreach (['Sosialisasi PKM dibuka' => 'pkm', 'Klinik proposal mahasiswa' => 'kegiatan', 'Pendataan prestasi semester ini' => 'prestasi'] as $title => $cat) {
            News::firstOrCreate(['slug' => Str::slug($title)], ['title' => $title, 'category_id' => NewsCategory::where('slug', $cat)->value('id'), 'author_id' => $admin?->id, 'excerpt' => 'Berita contoh untuk demonstrasi.', 'content' => '<p>Berita contoh untuk demonstrasi sistem.</p>', 'status' => 'published', 'published_at' => now()]);
        }

        foreach (['Coaching clinic PKM' => 5, 'Pelatihan penulisan ilmiah' => 12, 'Simulasi presentasi PIMNAS' => 21] as $title => $d) {
            Agenda::firstOrCreate(['slug' => Str::slug($title)], ['title' => $title, 'location' => 'Kampus Jimbaran', 'start_at' => now()->addDays($d)->setTime(9, 0), 'status' => 'published']);
        }

        foreach (['Pekan kreativitas', 'Pelepasan delegasi', 'Apresiasi prestasi'] as $title) {
            Gallery::firstOrCreate(['slug' => Str::slug($title)], ['title' => $title, 'event_date' => now(), 'is_published' => true]);
        }

        foreach (['SIMAK-NG' => 'https://simak-ng.unud.ac.id', 'Website UNUD' => 'https://www.unud.ac.id'] as $name => $url) {
            ExternalLink::firstOrCreate(['name' => $name], ['url' => $url, 'target' => '_blank', 'description' => 'Portal universitas', 'is_active' => true]);
        }

        foreach ([['[Nama Direktur]', 'Direktur Kemahasiswaan'], ['[Nama Kasubdit]', 'Kasubdit Prestasi dan Ormawa'], ['[Nama Kasi]', 'Kasi Prestasi']] as $i => [$name, $title]) {
            OrganizationalPosition::firstOrCreate(['title' => $title], ['name' => $name, 'sort_order' => $i, 'is_active' => true]);
        }

        $this->call(OrganisasiSeeder::class);

        Banner::firstOrCreate(['title' => 'Direktorat Kemahasiswaan Universitas Udayana'], ['subtitle' => 'Prestasi, PKM, dan bimbingan dalam satu tempat.', 'is_active' => true]);

        Storage::disk('public')->put('documents/contoh.pdf', "%PDF-1.4\n%%EOF");
        DirectorateDocument::firstOrCreate(['title' => 'Contoh Panduan Kemahasiswaan'], ['category' => 'panduan', 'description' => 'Berkas contoh.', 'file_path' => 'documents/contoh.pdf', 'original_filename' => 'contoh.pdf', 'mime_type' => 'application/pdf', 'file_size' => 14, 'is_public' => true, 'published_at' => now(), 'created_by' => $admin?->id]);

        foreach (User::all() as $u) {
            if (! DB::table('notifications')->where('notifiable_id', $u->id)->exists()) {
                DB::table('notifications')->insert(['id' => (string) Str::uuid(), 'type' => 'contoh', 'notifiable_type' => $u->getMorphClass(), 'notifiable_id' => $u->id, 'data' => json_encode(['title' => 'Selamat datang', 'message' => 'Akun Anda siap digunakan.', 'url' => '/dashboard']), 'created_at' => now(), 'updated_at' => now()]);
                app(ActivityLogger::class)->log($u, 'account.ready', 'Akun contoh disiapkan');
            }
        }
    }
}
