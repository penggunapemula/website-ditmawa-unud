<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\NewsCategory;
use App\Models\Service;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class DirectorateContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Direktorat Kemahasiswaan Universitas Udayana',
            'site_description' => 'Pusat Informasi, Layanan, dan Pengembangan Potensi Mahasiswa Universitas Udayana.',
            'profile_description' => 'Direktorat Kemahasiswaan Universitas Udayana menjadi pusat koordinasi layanan, informasi, pengembangan prestasi, kegiatan kemahasiswaan, dan dukungan pengembangan potensi mahasiswa.',
            'motto' => 'Unggul, Mandiri, dan Berbudaya',
            'footer_description' => 'Informasi resmi dan layanan kemahasiswaan Universitas Udayana.',
        ];

        foreach ($settings as $key => $value) {
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $categories = [
            ['Kegiatan', 'kegiatan'],
            ['Pengumuman', 'pengumuman'],
            ['Prestasi', 'prestasi'],
            ['PKM', 'pkm'],
            ['Kemahasiswaan', 'kemahasiswaan'],
        ];
        foreach ($categories as [$name, $slug]) {
            NewsCategory::updateOrCreate(['slug' => $slug], ['name' => $name, 'is_active' => true]);
        }

        $services = [
            ['Pengembangan Prestasi', 'Layanan informasi dan pengembangan prestasi akademik serta nonakademik mahasiswa.'],
            ['Program Kreativitas Mahasiswa', 'Informasi skema, periode, bimbingan, dan tahapan Program Kreativitas Mahasiswa.'],
            ['Organisasi Kemahasiswaan', 'Informasi pengembangan organisasi, kegiatan mahasiswa, dan koordinasi kemahasiswaan.'],
            ['Administrasi Kemahasiswaan', 'Akses informasi prosedur administratif dan pelayanan kemahasiswaan.'],
            ['Pengembangan Minat dan Bakat', 'Informasi kegiatan pengembangan minat, bakat, olahraga, seni, dan kepemimpinan.'],
            ['Beasiswa dan Dukungan Mahasiswa', 'Informasi kanal beasiswa dan dukungan pengembangan mahasiswa yang tersedia.'],
        ];
        foreach ($services as $index => [$name, $description]) {
            Service::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                ['name' => $name, 'short_description' => $description, 'sort_order' => $index + 1, 'is_active' => true]
            );
        }

        $faqs = [
            ['Bagaimana cara melihat pengumuman terbaru?', 'Gunakan menu Pengumuman untuk melihat seluruh pengumuman yang masih berlaku dan dipublikasikan.'],
            ['Di mana informasi layanan kemahasiswaan?', 'Informasi lengkap tersedia pada halaman Layanan dan dapat diperbarui oleh Operator.'],
            ['Apakah pengunjung perlu membuat akun?', 'Tidak. Pengunjung publik dapat membaca informasi tanpa login.'],
            ['Bagaimana mengakses sistem kemahasiswaan?', 'Gunakan menu Sistem Informasi untuk memilih layanan yang tersedia dan relevan.'],
        ];
        foreach ($faqs as $index => [$question, $answer]) {
            Faq::updateOrCreate(
                ['question' => $question],
                ['answer' => $answer, 'category' => 'umum', 'sort_order' => $index + 1, 'is_active' => true]
            );
        }
    }
};
