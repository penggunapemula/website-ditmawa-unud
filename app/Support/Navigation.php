<?php

namespace App\Support;

use App\Models\Aspiration;
use Illuminate\Support\Facades\DB;

/** Satu-satunya sumber menu operator (sidebar dan navigasi bawah). Setiap tujuan hanya muncul sekali. */
class Navigation
{
    public static function url(string $key): string
    {
        return match ($key) {
            'berita' => route('operator.news.index'),
            'pengumuman' => route('admin.announcements.index'),
            'jadwal' => route('operator.schedule.index'),
            'prestasi' => route('prestasi.admin.index'),
            'pkm-skema' => route('pkm.admin.scheme.index'),
            'pkm-periode' => route('pkm.admin.period.index'),
            default => route('operator.cms.section', $key),
        };
    }

    /** @return array<string,array<int,array{label:string,url:string,icon:string,badge:int}>> */
    public static function groups(): array
    {
        $item = fn (string $label, string $url, string $icon, int $badge = 0) => compact('label', 'url', 'icon', 'badge');
        $cms = fn (string $label, string $key, string $icon) => $item($label, self::url($key), $icon);

        return [
            'Ringkasan' => [$item('Dashboard', route('operator.dashboard'), 'home')],
            'Publikasi' => [
                $cms('Berita', 'berita', 'newspaper'), $cms('Pengumuman', 'pengumuman', 'megaphone'), $cms('Agenda', 'agenda', 'calendar'),
                $cms('Galeri', 'galeri', 'image'), $cms('Dokumen', 'dokumen', 'folder'), $cms('Tanya Jawab', 'faq', 'help'),
                $cms('Banner', 'banner', 'layout'), $cms('Cerita Mahasiswa', 'cerita', 'star'), $cms('Panduan Mahasiswa Baru', 'panduan', 'compass'),
            ],
            'Layanan' => [
                $cms('Katalog Layanan', 'layanan', 'layers'), $cms('Beasiswa', 'beasiswa', 'graduation'), $cms('Ormawa dan UKM', 'ormawa', 'users'),
                $cms('Alur Pendaftaran', 'alur', 'flow'), $cms('Sistem Informasi', 'tautan', 'link'), $cms('Jadwal Pendaftaran', 'jadwal', 'clock'),
            ],
            'Kemahasiswaan' => [
                $cms('Data Prestasi', 'prestasi', 'trophy'),
                $item('Proposal PKM', route('pkm.admin.index'), 'flask'),
                $item('Monev PKM', route('pkm.monitoring.index'), 'check-circle'),
                $cms('Skema PKM', 'pkm-skema', 'filter'), $cms('Periode PKM', 'pkm-periode', 'calendar'),
            ],
            'Laporan' => [$item('Statistik dan Cetak Laporan', route('operator.reports.index'), 'chart')],
            'Komunikasi' => [
                $item('Live Chat', route('live-chat.inbox'), 'chat', self::waitingChats()),
                $item('Aspirasi dan Pengaduan', route('operator.aspirations.index'), 'inbox', Aspiration::where('status', 'Baru')->count()),
            ],
            'Website' => [
                $item('Profil Direktorat', route('operator.profile-direktorat'), 'shield'), $cms('Struktur Organisasi', 'organisasi', 'users'),
                $cms('Menu Website', 'menu', 'menu'), $item('Pustaka Media', route('operator.media.index'), 'image'),
                $item('Log Aktivitas', route('operator.logs'), 'clock'), $item('Sampah', route('operator.trash.index'), 'trash'),
                $item('Cadangan Data', route('operator.backup.index'), 'download'), $item('Pengaturan', route('operator.settings'), 'sliders'),
            ],
            'Akun' => [$item('Profil Saya', route('operator.account'), 'user'), $item('Lihat Website', route('home'), 'eye')],
        ];
    }

    public static function waitingChats(): int
    {
        return DB::table('live_chats as c')->where('mode', 'operator')->where('status', 'aktif')
            ->whereRaw("(select sender from live_chat_messages m where m.live_chat_id = c.id order by m.id desc limit 1) = 'user'")->count();
    }
}
