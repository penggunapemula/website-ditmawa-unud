<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\User;
use App\Modules\Chat\Models\GuidanceSession;

/** Menu sidebar per role. Satu sumber agar tampilan dan hak akses konsisten. */
class Navigation
{
    /**
     * @return array<int,array{label:string,items:array<int,array{label:string,route:string,icon:string,match:string,badge?:int}>}>
     */
    public function for(User $user): array
    {
        $item = fn (string $label, string $route, string $icon, ?string $match = null, ?int $badge = null) => array_filter([
            'label' => $label, 'route' => $route, 'icon' => $icon, 'match' => $match ?? $route, 'badge' => $badge,
        ], fn ($v) => $v !== null);

        $competitions = $item('Kompetisi', 'competitions.index', 'trophy', 'competitions.*');
        $chat = $item('Chat & Bimbingan', 'chat.index', 'chat', 'chat.*');
        $activity = $item('Riwayat Aktivitas', 'activity.index', 'clock');

        return match ($user->role) {
            UserRole::Mahasiswa => [
                ['label' => 'Utama', 'items' => [$item('Dashboard', 'dashboard.mahasiswa', 'home', 'dashboard.*')]],
                ['label' => 'Layanan', 'items' => [
                    $competitions,
                    $item('Prestasi Saya', 'prestasi.mahasiswa.index', 'trophy', 'prestasi.mahasiswa.*'),
                    $item('PKM Saya', 'pkm.mahasiswa.index', 'flask', 'pkm.mahasiswa.*'),
                    $item('Pembinaan & Monev PKM', 'pkm.monitoring.index', 'chart', 'pkm.monitoring.*'),
                ]],
                ['label' => 'Komunikasi & Arsip', 'items' => [$chat, $item('Jadwal Bimbingan', 'guidance.index', 'calendar', 'guidance.*'), $item('Pusat Dokumen', 'documents.index', 'folder'), $activity, $item('Tentang & Organisasi', 'directorate.about', 'users')]],
                ['label' => 'Informasi Publik', 'items' => [
                    $item('Galeri Prestasi', 'prestasi.public.index', 'image'),
                    $item('Informasi PKM', 'pkm.public.index', 'megaphone'),
                ]],
            ],
            UserRole::Dosen => [
                ['label' => 'Utama', 'items' => [$item('Dashboard', 'dashboard.dosen', 'home', 'dashboard.*')]],
                ['label' => 'Persetujuan', 'items' => [
                    $item('Verifikasi Prestasi', 'prestasi.dosen.index', 'trophy', 'prestasi.dosen.*'),
                    $item('Bimbingan PKM', 'pkm.dosen.supervision', 'flask', 'pkm.dosen.*'),
                    $item('Review Proposal PKM', 'pkm.dosen.reviewer.index', 'badge-check', 'pkm.dosen.reviewer.*'),
                    $item('Review Kompetisi', 'competitions.reviews', 'badge-check', 'competitions.*'),
                    $item('Pembinaan & Monev PKM', 'pkm.monitoring.index', 'chart', 'pkm.monitoring.*'),
                ]],
                ['label' => 'Komunikasi & Arsip', 'items' => [$chat, $item('Jadwal Bimbingan', 'guidance.index', 'calendar', 'guidance.*', $this->guidancePending($user)), $activity, $item('Tentang & Organisasi', 'directorate.about', 'users')]],
            ],
            UserRole::Admin => [
                ['label' => 'Utama', 'items' => [$item('Dashboard', 'operator.dashboard', 'home', 'operator.dashboard')]],
                ['label' => 'Konten website', 'items' => [
                    $item('Jadwal Pendaftaran', 'operator.schedule.index', 'calendar', 'operator.schedule.*'),
                    $item('Berita', 'operator.news.index', 'megaphone', 'operator.news.*'),
                    $item('Pengumuman', 'admin.announcements.index', 'megaphone', 'admin.announcements.*'),
                    $item('Laporan', 'operator.reports.index', 'chart', 'operator.reports.*'),
                    $item('Live Chat', 'live-chat.inbox', 'chat'),
                    $item('Pengaturan', 'operator.settings', 'layers')]],
                ['label' => 'Verifikasi', 'items' => [
                    $competitions,
                    $item('Verifikasi Prestasi', 'prestasi.admin.index', 'trophy', 'prestasi.admin.*'),
                    $item('Verifikasi PKM', 'pkm.admin.index', 'flask', 'pkm.admin.index|pkm.admin.show'),
                    $item('Pembinaan & Monev PKM', 'pkm.monitoring.index', 'chart', 'pkm.monitoring.*'),
                    $item('Skema PKM', 'pkm.admin.scheme.index', 'layers', 'pkm.admin.scheme.*'),
                    $item('Periode PKM', 'pkm.admin.period.index', 'calendar', 'pkm.admin.period.*'),
                ]],
                ['label' => 'Pengelolaan', 'items' => [
                    $item('CMS Direktorat', 'operator.dashboard', 'layout', 'operator.*'),
                    $item('Berita Publik', 'operator.news.index', 'newspaper', 'operator.news.*'),
                    $item('Pengumuman', 'admin.announcements.index', 'megaphone', 'admin.announcements.*'),
                    $item('Pengaturan Website', 'operator.settings', 'sliders', 'operator.settings'),
                    $item('Pengguna & Hak Akses', 'admin.users.index', 'users', 'admin.users.*'),
                    $item('Laporan', 'operator.reports.index', 'chart', 'operator.reports.*'),
                ]],
                ['label' => 'Komunikasi & Arsip', 'items' => [$chat, $activity, $item('Tentang & Organisasi', 'directorate.about', 'users')]],
            ],
        };
    }

    /**
     * Empat tujuan utama untuk bilah navigasi bawah (mobile).
     *
     * @return array<int,array<string,mixed>>
     */
    public function primary(User $user): array
    {
        $item = fn (string $label, string $short, string $route, string $icon, string $match) => compact('label', 'short', 'route', 'icon', 'match');

        return match ($user->role) {
            UserRole::Mahasiswa => [
                $item('Dashboard', 'Beranda', 'dashboard.mahasiswa', 'home', 'dashboard.*'),
                $item('Prestasi Saya', 'Prestasi', 'prestasi.mahasiswa.index', 'trophy', 'prestasi.mahasiswa.*'),
                $item('PKM Saya', 'PKM', 'pkm.mahasiswa.index', 'flask', 'pkm.mahasiswa.*'),
                $item('Chat & Bimbingan', 'Chat', 'chat.index', 'chat', 'chat.*|guidance.*'),
            ],
            UserRole::Dosen => [
                $item('Dashboard', 'Beranda', 'dashboard.dosen', 'home', 'dashboard.*'),
                $item('Verifikasi Prestasi', 'Prestasi', 'prestasi.dosen.index', 'trophy', 'prestasi.dosen.*'),
                $item('Bimbingan PKM', 'PKM', 'pkm.dosen.supervision', 'flask', 'pkm.dosen.*'),
                $item('Chat & Bimbingan', 'Chat', 'chat.index', 'chat', 'chat.*|guidance.*') + array_filter(['badge' => $this->guidancePending($user)]),
            ],
            UserRole::Admin => [
                $item('Dashboard', 'Beranda', 'operator.dashboard', 'home', 'operator.dashboard'),
                $item('Verifikasi Prestasi', 'Prestasi', 'prestasi.admin.index', 'trophy', 'prestasi.admin.*'),
                $item('Verifikasi PKM', 'PKM', 'pkm.admin.index', 'flask', 'pkm.admin.*'),
                $item('Laporan', 'Laporan', 'operator.reports.index', 'chart', 'operator.reports.*'),
            ],
        };
    }

    /** Permintaan bimbingan yang menunggu keputusan dosen. */
    private function guidancePending(User $user): ?int
    {
        $n = GuidanceSession::where('lecturer_id', $user->id)->where('status', 'requested')->count();

        return $n > 0 ? $n : null;
    }
}
