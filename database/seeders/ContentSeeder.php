<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Guide;
use App\Models\NewsCategory;
use App\Models\Service;
use App\Models\WebsiteSetting;
use App\Modules\Prestasi\Models\AchievementCategory;
use App\Modules\Prestasi\Models\AchievementLevel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Isi awal. firstOrCreate: suntingan operator tidak pernah tertimpa. */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['site_name' => 'Direktorat Kemahasiswaan', 'site_description' => 'Layanan, informasi, dan pengembangan mahasiswa Universitas Udayana.', 'profile_description' => 'Direktorat Kemahasiswaan Universitas Udayana mengoordinasikan layanan, informasi, pengembangan prestasi, dan kegiatan kemahasiswaan.', 'motto' => 'Unggul, Mandiri, dan Berbudaya', 'address' => 'Jalan Raya Kampus Unud, Bukit Jimbaran, Kuta Selatan, Badung, Bali 80361'] as $key => $value) {
            WebsiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
        foreach (['Kegiatan', 'Pengumuman', 'Prestasi', 'PKM', 'Kemahasiswaan'] as $name) {
            NewsCategory::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'is_active' => true]);
        }
        foreach (['Universitas', 'Wilayah', 'Nasional', 'Internasional'] as $i => $name) {
            AchievementLevel::firstOrCreate(['name' => $name], ['sort_order' => $i + 1]);
        }
        foreach (['Akademik', 'Penalaran', 'Seni', 'Olahraga', 'Kewirausahaan'] as $name) {
            AchievementCategory::firstOrCreate(['name' => $name], ['is_active' => true]);
        }
        $services = [
            ['Pengembangan Prestasi', 'Penalaran dan Kreativitas', 'trophy', 'Informasi dan pengembangan prestasi akademik serta nonakademik.'],
            ['Program Kreativitas Mahasiswa', 'Penalaran dan Kreativitas', 'flask', 'Skema, periode, pembimbingan, dan tahapan PKM.'],
            ['Organisasi Kemahasiswaan', 'Organisasi', 'users', 'Pengembangan organisasi dan koordinasi kegiatan mahasiswa.'],
            ['Pengembangan Minat dan Bakat', 'Minat dan Bakat', 'graduation', 'Kegiatan minat, bakat, olahraga, seni, dan kepemimpinan.'],
            ['Beasiswa dan Dukungan Mahasiswa', 'Kesejahteraan', 'wallet', 'Kanal beasiswa dan dukungan pengembangan mahasiswa.'],
            ['Pembinaan Wirausaha Mahasiswa', 'Kewirausahaan', 'briefcase', 'Pendampingan usaha mahasiswa, termasuk P2MW.'],
            ['Persiapan Karier', 'Karier', 'briefcase', 'Arahan menuju layanan karier universitas.'],
        ];
        foreach ($services as $i => [$name, $category, $icon, $text]) {
            $service = Service::withTrashed()->firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'short_description' => $text, 'sort_order' => $i + 1, 'is_active' => true]);
            if (! $service->category) {
                $service->update(['category' => $category, 'icon' => $icon]);
            }
        }
        foreach ([
            ['Apakah pengunjung perlu membuat akun?', 'Tidak. Seluruh informasi, live chat, dan formulir aspirasi dapat dipakai tanpa akun.'],
            ['Di mana informasi layanan kemahasiswaan?', 'Buka menu Layanan, lalu pilih Katalog Layanan.'],
            ['Bagaimana mengakses sistem kemahasiswaan?', 'Buka menu Sistem Informasi dan pilih sistem yang dituju.'],
            ['Bagaimana melacak aspirasi yang sudah dikirim?', 'Gunakan nomor tiket dan kode rahasia pada halaman Lacak Aspirasi.'],
        ] as $i => [$question, $answer]) {
            Faq::withTrashed()->firstOrCreate(['question' => $question], ['answer' => $answer, 'category' => 'umum', 'sort_order' => $i + 1, 'is_active' => true]);
        }
        foreach ([
            ['Aktifkan akun IMISSU', 'Akun tunggal untuk layanan digital Unud.', 'https://imissu.unud.ac.id'],
            ['Kenali SIMAK-NG', 'Dipakai untuk urusan akademik.', 'https://simak-ng.unud.ac.id'],
            ['Catat kegiatan di siSAKTI', 'Simpan bukti kegiatan sejak awal untuk SKP mahasiswa.', 'https://sisakti.unud.ac.id'],
            ['Cari beasiswa', 'Periksa jadwal dan persyaratan beasiswa.', 'https://beasiswa.unud.ac.id'],
        ] as $i => [$title, $text, $url]) {
            Guide::withTrashed()->firstOrCreate(['title' => $title], ['description' => $text, 'url' => $url, 'sort_order' => $i + 1, 'is_active' => true]);
        }
    }
}
