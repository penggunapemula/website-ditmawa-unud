<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@unud.ac.id')->first();
        $items = [
            ['Jadwal bimbingan kini online', 'Ajukan jadwal bimbingan dengan dosen pembimbing lewat menu Jadwal Bimbingan, lalu pantau logbook Anda di sana.', 'layanan'],
            ['Pembukaan pendaftaran PKM', 'Periksa menu PKM untuk periode, skema, dan batas waktu pengajuan proposal terbaru.', 'pkm'],
            ['Pengajuan prestasi', 'Unggah sertifikat prestasi Anda agar dapat diverifikasi dosen pembimbing dan ditampilkan di galeri prestasi.', 'prestasi'],
        ];
        foreach ($items as [$title, $body, $category]) {
            Announcement::updateOrCreate(['title' => $title], ['body' => $body, 'category' => $category, 'is_published' => true, 'published_at' => now(), 'created_by' => $admin?->id]);
        }
    }
}
