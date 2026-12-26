<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Aspiration;
use App\Models\Competition;
use App\Models\CompetitionRegistration;
use App\Models\DirectorateDocument;
use App\Models\ExternalLink;
use App\Models\News;
use App\Models\PageFeedback;
use App\Models\Scholarship;
use App\Models\Service;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmTeam;
use App\Modules\Prestasi\Models\Achievement;
use App\Support\Navigation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $months = in_array((int) $request->query('bulan'), [1, 6, 12], true) ? (int) $request->query('bulan') : 6;
        $closing = Competition::whereBetween('close_at', [today(), today()->addDays(14)])->count();

        $todo = array_values(array_filter([
            ['Aspirasi belum ditanggapi', Aspiration::where('status', 'Baru')->count(), route('operator.aspirations.index', ['status' => 'Baru'])],
            ['Live chat belum dibalas', Navigation::waitingChats(), route('live-chat.inbox')],
            ['Draf prestasi', Achievement::where('status', '!=', 'approved')->count(), route('prestasi.admin.index', ['status' => 'draft'])],
            ['Draf berita', News::where('status', 'draft')->count(), route('operator.news.index', ['status' => 'draft'])],
            ['Pendaftaran tutup dalam 14 hari', $closing, route('operator.schedule.index')],
            ['Beasiswa sudah lewat tenggat tetapi masih terbit', Scholarship::published()->where('close_at', '<', today())->count(), Navigation::url('beasiswa')],
            ['Pengumuman kedaluwarsa masih terbit', Announcement::where('is_published', true)->where('expires_at', '<', today())->count(), route('admin.announcements.index')],
            ['Tautan tidak dapat dibuka', ExternalLink::where('check_result', 'like', 'Gagal%')->count(), Navigation::url('tautan')],
        ], fn ($row) => $row[1] > 0));

        $figures = [
            ['Berita terbit', News::published()->count(), Navigation::url('berita')],
            ['Pengumuman aktif', Announcement::live()->count(), Navigation::url('pengumuman')],
            ['Agenda mendatang', Agenda::published()->where('start_at', '>=', now())->count(), Navigation::url('agenda')],
            ['Dokumen', DirectorateDocument::count(), Navigation::url('dokumen')],
            ['Layanan', Service::count(), Navigation::url('layanan')],
            ['Beasiswa dibuka', Scholarship::published()->where('open_at', '<=', today())->where('close_at', '>=', today())->count(), Navigation::url('beasiswa')],
            ['Prestasi', Achievement::count(), Navigation::url('prestasi')],
            ['Peserta PKM', PkmTeam::count(), route('pkm.admin.index')],
        ];

        $start = now()->startOfMonth()->subMonths($months - 1);
        $labels = collect(range(0, $months - 1))->map(fn ($i) => $start->copy()->addMonths($i));
        $count = function ($query) use ($labels, $start) {
            $byMonth = $query->where('created_at', '>=', $start)->pluck('created_at')->countBy(fn ($d) => $d->format('Y-m'));

            return $labels->map(fn ($m) => (int) $byMonth->get($m->format('Y-m'), 0))->all();
        };
        $registrations = fn (string $word) => CompetitionRegistration::whereHas('competition', fn ($q) => $q->whereRaw('lower(name) like ?', ["%{$word}%"]));

        return view('operator.dashboard', [
            'todo' => $todo,
            'figures' => $figures,
            'months' => $months,
            'labels' => $labels->map(fn ($m) => $m->translatedFormat('M y'))->all(),
            'series' => ['Prestasi' => $count(Achievement::query()), 'PKM' => $count(PkmSubmission::query()), 'P2MW' => $count($registrations('p2mw')), 'Pilmapres' => $count($registrations('pilmapres'))],
            'agendas' => Agenda::published()->where('start_at', '>=', now())->orderBy('start_at')->take(4)->get(),
            'news' => News::latest()->take(4)->get(),
            'activities' => ActivityLog::with('user')->latest('id')->take(8)->get(),
            'feedback' => PageFeedback::selectRaw('path, sum(helpful) as yes, count(*) as total')->groupBy('path')->orderByDesc('total')->take(5)->get(),
        ]);
    }
}
